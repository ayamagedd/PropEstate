<?php

namespace App\Http\Controllers;

use App\Models\Review;
use App\Models\Property;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReviewController extends Controller
{
    /**
     * Store a new review for a property.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'property_id' => 'required|exists:properties,id',
            'rating'      => 'required|integer|min:1|max:5',
            'title'       => 'nullable|string|max:255',
            'comment'     => 'required|string|min:10|max:2000',
        ]);

        $user = auth()->user();
        $property = Property::findOrFail($validated['property_id']);

        // Prevent reviewing own property
        if ($property->user_id === $user->id) {
            return back()->with('error', 'You cannot review your own property.');
        }

        // Check if already reviewed
        if ($user->hasReviewed($property->id)) {
            return back()->with('error', 'You have already reviewed this property.');
        }

        DB::beginTransaction();
        try {
            Review::create([
                'user_id'     => $user->id,
                'property_id' => $property->id,
                'agent_id'    => $property->user_id,
                'rating'      => $validated['rating'],
                'title'       => strip_tags($validated['title'] ?? ''),
                'comment'     => strip_tags($validated['comment']),
                'is_approved' => false, // Requires admin moderation
            ]);

            DB::commit();

            if ($request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Review submitted! It will be visible after moderation.',
                ]);
            }

            return back()->with('success', 'Review submitted! It will be visible after moderation.');
        } catch (\Exception $e) {
            DB::rollback();
            \Log::error('Review creation failed: ' . $e->getMessage());

            if ($request->ajax()) {
                return response()->json(['error' => 'Failed to submit review. Please try again.'], 500);
            }
            return back()->with('error', 'Failed to submit review. Please try again.');
        }
    }

    /**
     * Get reviews for a property (JSON for AJAX loading).
     */
    public function forProperty($propertyId)
    {
        $reviews = Review::where('property_id', $propertyId)
            ->approved()
            ->with('user:id,name')
            ->latest()
            ->paginate(10);

        return response()->json($reviews);
    }
}
