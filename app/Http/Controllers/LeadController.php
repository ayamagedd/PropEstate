<?php

namespace App\Http\Controllers;

use App\Models\Lead;
use App\Models\Property;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use App\Mail\LeadNotificationMail;
use App\Jobs\SendLeadSmsNotification;
use App\Services\LeadAssignmentService;

class LeadController extends Controller
{
    /**
     * Display a listing of leads for the authenticated agent
     */
    public function index()
    {
        $uid = auth()->id();

        // Visible leads = (a) leads assigned to me, OR
        //                 (b) unassigned leads where I'm a candidate.
        $leads = Lead::where(function ($q) use ($uid) {
                $q->where(function ($q2) use ($uid) {
                    $q2->where('is_assigned', true)->where('user_id', $uid);
                })->orWhere(function ($q2) use ($uid) {
                    $q2->where('is_assigned', false)
                       ->whereHas('candidates', fn ($cq) => $cq->where('users.id', $uid));
                });
            })
            ->with('property')
            ->latest()
            ->paginate(15);

        $stats = [
            'total' => Lead::where('user_id', auth()->id())->count(),
            'new' => Lead::where('user_id', auth()->id())->where('status', 'new')->count(),
            'contacted' => Lead::where('user_id', auth()->id())->where('status', 'contacted')->count(),
            'closed' => Lead::where('user_id', auth()->id())->where('status', 'closed')->count(),
            'conversion_rate' => $this->calculateConversionRate(),
            'total_potential_revenue' => Lead::where('user_id', auth()->id())
                ->where('status', '!=', 'lost')
                ->sum('offered_price') * 0.03
        ];

        return view('leads.index', compact('leads', 'stats'));
    }

    /**
     * Store a newly created lead (public — anyone can inquire)
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'property_id' => 'required|exists:properties,id',
            'buyer_name' => 'required|string|max:255',
            'buyer_email' => 'required|email|max:255',
            'buyer_phone' => 'required|string|max:20',
            'notes' => 'nullable|string|max:2000',
            'offered_price' => 'nullable|numeric|min:0'
        ]);

        $property = Property::findOrFail($validated['property_id']);

        // Security: only allow inquiries on approved properties
        if ($property->status !== 'approved') {
            abort(404);
        }

        DB::beginTransaction();
        try {
            // Lead arrives *unassigned* — an admin picks the agent later.
            // user_id stays null until that happens.
            $lead = Lead::create([
                'property_id'   => $validated['property_id'],
                'user_id'       => null,
                'buyer_name'    => strip_tags($validated['buyer_name']),
                'buyer_email'   => $validated['buyer_email'],
                'buyer_phone'   => strip_tags($validated['buyer_phone']),
                'notes'         => strip_tags($validated['notes'] ?? ''),
                'offered_price' => $validated['offered_price'] ?? $property->price,
                'status'        => 'new',
                'is_assigned'   => false,
            ]);

            // Build the candidate set: listing owner + every agent whose
            // coverage area matches the property's area.  All of them get
            // read access on their dashboard and an email notification.
            $assign = app(LeadAssignmentService::class);
            $candidates = collect([$property->user])
                ->merge(
                    $assign->secondaryAgentsForProperty($property)
                           ->map(fn ($a) => $a->user)
                           ->filter()
                )
                ->filter()
                ->unique('id');

            $lead->candidates()->sync($candidates->pluck('id')->all());

            // Notify every candidate by email (queued) and the listing
            // owner by SMS.
            foreach ($candidates as $candidate) {
                try {
                    Mail::to($candidate->email)->send(new LeadNotificationMail($lead));
                } catch (\Exception $mailEx) {
                    Log::warning("Lead mail to {$candidate->email} failed: " . $mailEx->getMessage());
                }
            }
            SendLeadSmsNotification::dispatch($lead->id);

            DB::commit();

            if ($request->ajax()) {
                return response()->json(['success' => true, 'message' => 'Inquiry sent successfully!']);
            }

            return back()->with('success', 'Your inquiry has been sent to the agent!');
        } catch (\Exception $e) {
            DB::rollback();
            Log::error('Lead creation failed: ' . $e->getMessage());

            if ($request->ajax()) {
                return response()->json(['error' => 'Failed to send inquiry. Please try again.'], 500);
            }
            return back()->with('error', 'Error sending inquiry. Please try again.');
        }
    }

    /**
     * Display the specified lead (ownership enforced)
     */
    public function show($id)
    {
        $uid  = auth()->id();
        $lead = Lead::with(['property', 'property.user', 'tasks', 'candidates'])
                    ->findOrFail($id);

        // Allow view if assigned to me OR I'm a candidate while it's pending.
        $isOwner     = $lead->is_assigned && $lead->user_id === $uid;
        $isCandidate = !$lead->is_assigned && $lead->candidates->contains('id', $uid);
        if (!$isOwner && !$isCandidate && !auth()->user()?->is_admin) {
            abort(403);
        }

        $activities = $this->getLeadActivities($lead);

        return view('leads.show', compact('lead', 'activities'));
    }

    /**
     * Update lead status (ownership enforced)
     */
    public function updateStatus(Request $request, $id)
    {
        $lead = Lead::findOrFail($id);

        // Only the assigned agent can change the status.  Candidates may
        // see the lead but cannot act on it until an admin assigns it.
        if (!$lead->is_assigned || $lead->user_id !== auth()->id()) {
            abort(403, 'This lead has not been assigned to you yet.');
        }

        $request->validate([
            'status' => 'required|in:new,contacted,viewing,negotiation,closed,lost'
        ]);

        DB::beginTransaction();
        try {
            $updates = ['status' => $request->status];

            if ($request->status == 'contacted' && !$lead->contacted_at) {
                $updates['contacted_at'] = now();
            }

            if (in_array($request->status, ['closed', 'lost']) && !$lead->closed_at) {
                $updates['closed_at'] = now();
            }

            if ($request->filled('notes')) {
                $updates['notes'] = strip_tags($request->notes);
            }

            if ($request->filled('offered_price')) {
                $updates['offered_price'] = $request->offered_price;
            }

            $lead->update($updates);

            DB::commit();

            if ($request->ajax()) {
                return response()->json(['success' => true, 'message' => 'Lead status updated successfully!']);
            }

            return back()->with('success', 'Lead status updated successfully!');
        } catch (\Exception $e) {
            DB::rollback();
            Log::error('Lead status update failed: ' . $e->getMessage());

            if ($request->ajax()) {
                return response()->json(['error' => 'Error updating lead status. Please try again.'], 500);
            }
            return back()->with('error', 'Error updating lead status. Please try again.');
        }
    }

    /**
     * Display leads for the agent dashboard
     */
    public function myLeads()
    {
        $uid = auth()->id();
        $visibilityScope = function ($q) use ($uid) {
            $q->where(function ($q2) use ($uid) {
                $q2->where('is_assigned', true)->where('user_id', $uid);
            })->orWhere(function ($q2) use ($uid) {
                $q2->where('is_assigned', false)
                   ->whereHas('candidates', fn ($cq) => $cq->where('users.id', $uid));
            });
        };

        $leads = Lead::where($visibilityScope)
            ->with('property')
            ->latest()
            ->paginate(10);

        $statusCountsRaw = Lead::where('user_id', auth()->id())
            ->select('status', DB::raw('COUNT(*) as count'))
            ->groupBy('status')
            ->pluck('count', 'status')
            ->toArray();
            
        $statusCounts = array_merge([
            'new' => 0,
            'contacted' => 0,
            'viewing' => 0,
            'negotiation' => 0,
            'closed' => 0,
            'lost' => 0
        ], $statusCountsRaw);

        $recentLeads = Lead::where('user_id', auth()->id())
            ->with('property')
            ->latest()
            ->limit(5)
            ->get();

        return view('dashboard.leads', compact('leads', 'statusCounts', 'recentLeads'));
    }

    /**
     * Calculate conversion rate for the agent
     */
    private function calculateConversionRate()
    {
        $totalLeads = Lead::where('user_id', auth()->id())->count();
        $closedLeads = Lead::where('user_id', auth()->id())
            ->where('status', 'closed')->count();

        if ($totalLeads == 0) return 0;
        return round(($closedLeads / $totalLeads) * 100, 2);
    }

    /**
     * Get lead activity timeline
     */
    private function getLeadActivities($lead)
    {
        $activities = [];

        $activities[] = [
            'type' => 'created',
            'description' => 'Lead was created',
            'date' => $lead->created_at,
            'icon' => 'fa-plus-circle',
            'color' => 'success'
        ];

        if ($lead->contacted_at) {
            $activities[] = [
                'type' => 'status_change',
                'description' => 'Lead was contacted',
                'date' => $lead->contacted_at,
                'icon' => 'fa-phone',
                'color' => 'info'
            ];
        }

        if ($lead->closed_at && $lead->status == 'closed') {
            $activities[] = [
                'type' => 'status_change',
                'description' => 'Deal successfully closed!',
                'date' => $lead->closed_at,
                'icon' => 'fa-check-circle',
                'color' => 'success'
            ];
        } elseif ($lead->closed_at && $lead->status == 'lost') {
            $activities[] = [
                'type' => 'status_change',
                'description' => 'Deal was lost',
                'date' => $lead->closed_at,
                'icon' => 'fa-times-circle',
                'color' => 'danger'
            ];
        }

        return collect($activities)->sortByDesc('date');
    }
}