<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Property;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class PropertyApprovalController extends Controller
{
    /**
     * Display pending properties for admin approval.
     */
    public function index()
    {
        $properties = Property::with('user')
            ->where('status', 'pending')
            ->latest()
            ->paginate(20);

        return view('admin.properties.pending', compact('properties'));
    }

    /**
     * Approve a property.
     */
    public function approve($id)
    {
        $property = Property::findOrFail($id);
        $property->update([
            'status'     => 'approved',
            'approved_at'=> now(),
            'rejection_notes' => null,
        ]);

        Log::info("Admin #" . auth()->id() . " approved property #{$id} ('{$property->title}')");

        return redirect()->back()->with('success', "Property '{$property->title}' has been approved!");
    }

    /**
     * Reject a property with notes.
     */
    public function reject(Request $request, $id)
    {
        $request->validate([
            'rejection_notes' => 'required|string|max:1000',
        ]);

        $property = Property::findOrFail($id);
        $property->update([
            'status'          => 'rejected',
            'rejection_notes' => strip_tags($request->rejection_notes),
        ]);

        Log::info("Admin #" . auth()->id() . " rejected property #{$id}");

        return redirect()->back()->with('success', "Property '{$property->title}' has been rejected.");
    }

    /**
     * Bulk approve multiple properties.
     */
    public function bulkApprove(Request $request)
    {
        $request->validate([
            'property_ids'   => 'required|array|min:1',
            'property_ids.*' => 'integer|exists:properties,id',
        ]);

        $count = Property::whereIn('id', $request->property_ids)
            ->where('status', 'pending')
            ->update([
                'status'     => 'approved',
                'approved_at'=> now(),
            ]);

        Log::info("Admin #" . auth()->id() . " bulk approved {$count} properties");

        return redirect()->back()->with('success', "{$count} properties approved!");
    }
}
