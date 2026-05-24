<?php

namespace App\Http\Controllers;

use App\Models\PropertyVisit;
use App\Models\Property;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PropertyVisitController extends Controller
{
    /**
     * Schedule a property visit (buyer action).
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'property_id' => 'required|exists:properties,id',
            'visit_date'  => 'required|date|after:today',
            'visit_time'  => 'required|string|max:10',
            'notes'       => 'nullable|string|max:500',
        ]);

        $property = Property::findOrFail($validated['property_id']);

        DB::beginTransaction();
        try {
            $visit = PropertyVisit::create([
                'user_id'     => auth()->id(),
                'property_id' => $property->id,
                'agent_id'    => $property->user_id,
                'visit_date'  => $validated['visit_date'],
                'visit_time'  => $validated['visit_time'],
                'status'      => 'pending',
                'notes'       => strip_tags($validated['notes'] ?? ''),
            ]);

            DB::commit();

            if ($request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Visit request submitted! The agent will confirm shortly.',
                ]);
            }

            return back()->with('success', 'Visit request submitted! The agent will confirm shortly.');
        } catch (\Exception $e) {
            DB::rollback();
            \Log::error('Visit scheduling failed: ' . $e->getMessage());

            if ($request->ajax()) {
                return response()->json(['error' => 'Failed to schedule visit.'], 500);
            }
            return back()->with('error', 'Failed to schedule visit. Please try again.');
        }
    }

    /**
     * List visits for the authenticated agent.
     */
    public function agentVisits()
    {
        $visits = PropertyVisit::where('agent_id', auth()->id())
            ->with(['user:id,name,email,phone', 'property:id,title,slug,address'])
            ->latest('visit_date')
            ->paginate(15);

        $stats = [
            'pending'   => PropertyVisit::where('agent_id', auth()->id())->where('status', 'pending')->count(),
            'confirmed' => PropertyVisit::where('agent_id', auth()->id())->where('status', 'confirmed')->count(),
            'upcoming'  => PropertyVisit::where('agent_id', auth()->id())
                ->whereIn('status', ['pending', 'confirmed'])
                ->where('visit_date', '>=', now()->toDateString())
                ->count(),
        ];

        return view('dashboard.visits', compact('visits', 'stats'));
    }

    /**
     * List visits for the authenticated buyer.
     */
    public function myVisits()
    {
        $visits = PropertyVisit::where('user_id', auth()->id())
            ->with(['property:id,title,slug,address,price', 'agent:id,name'])
            ->latest('visit_date')
            ->paginate(15);

        return view('dashboard.my-visits', compact('visits'));
    }

    /**
     * Update visit status (agent action).
     */
    public function updateStatus(Request $request, $id)
    {
        $visit = PropertyVisit::where('agent_id', auth()->id())->findOrFail($id);

        $request->validate([
            'status'      => 'required|in:confirmed,cancelled,completed',
            'agent_notes' => 'nullable|string|max:500',
        ]);

        $visit->update([
            'status'      => $request->status,
            'agent_notes' => strip_tags($request->agent_notes ?? ''),
        ]);

        if ($request->ajax()) {
            return response()->json(['success' => true, 'message' => 'Visit status updated!']);
        }

        return back()->with('success', 'Visit status updated!');
    }
}
