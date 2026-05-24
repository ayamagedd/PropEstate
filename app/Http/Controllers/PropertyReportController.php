<?php

namespace App\Http\Controllers;

use App\Models\PropertyReport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PropertyReportController extends Controller
{
    /**
     * Submit a property report.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'property_id' => 'required|exists:properties,id',
            'reason'      => 'required|in:inaccurate_info,duplicate,scam,inappropriate_content,already_sold,wrong_price,other',
            'description' => 'nullable|string|max:1000',
        ]);

        // Rate limit: max 3 reports per user per day
        $todayCount = PropertyReport::where('user_id', auth()->id())
            ->whereDate('created_at', now()->toDateString())
            ->count();

        if ($todayCount >= 3) {
            return back()->with('error', 'You can only submit 3 reports per day.');
        }

        DB::beginTransaction();
        try {
            PropertyReport::create([
                'user_id'     => auth()->id(),
                'property_id' => $validated['property_id'],
                'reason'      => $validated['reason'],
                'description' => strip_tags($validated['description'] ?? ''),
                'status'      => 'pending',
            ]);

            DB::commit();

            if ($request->ajax()) {
                return response()->json(['success' => true, 'message' => 'Report submitted. Thank you!']);
            }

            return back()->with('success', 'Report submitted. Our team will review it shortly.');
        } catch (\Exception $e) {
            DB::rollback();
            \Log::error('Property report failed: ' . $e->getMessage());

            if ($request->ajax()) {
                return response()->json(['error' => 'Failed to submit report.'], 500);
            }
            return back()->with('error', 'Failed to submit report. Please try again.');
        }
    }
}
