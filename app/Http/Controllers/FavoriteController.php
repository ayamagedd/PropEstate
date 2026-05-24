<?php

namespace App\Http\Controllers;

use App\Models\Favorite;
use App\Models\Property;
use Illuminate\Http\Request;

class FavoriteController extends Controller
{
    /**
     * Toggle favorite status for a property.
     */
    public function toggle(Request $request)
    {
        $request->validate([
            'property_id' => 'required|exists:properties,id',
        ]);

        $userId = auth()->id();
        $propertyId = $request->property_id;

        $existing = Favorite::where('user_id', $userId)
            ->where('property_id', $propertyId)
            ->first();

        if ($existing) {
            $existing->delete();
            $isFavorited = false;
            $message = 'Property removed from favorites.';
        } else {
            Favorite::create([
                'user_id'     => $userId,
                'property_id' => $propertyId,
            ]);
            $isFavorited = true;
            $message = 'Property added to favorites!';
        }

        if ($request->ajax()) {
            return response()->json([
                'success'      => true,
                'is_favorited' => $isFavorited,
                'message'      => $message,
                'count'        => Favorite::where('property_id', $propertyId)->count(),
            ]);
        }

        return back()->with('success', $message);
    }

    /**
     * Display user's favorited properties.
     */
    public function index()
    {
        $favorites = Favorite::where('user_id', auth()->id())
            ->with(['property' => function ($q) {
                $q->with('amenities');
            }])
            ->latest()
            ->paginate(12);

        return view('dashboard.favorites', compact('favorites'));
    }
}
