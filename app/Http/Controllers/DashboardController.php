<?php

namespace App\Http\Controllers;

use App\Models\Property;
use App\Models\Lead;
use App\Models\Task;
use App\Models\User;
use App\Models\RecentlyViewed;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        // Role-specific dashboard data
        if ($user->is_admin) {
            return redirect()->route('admin.dashboard');
        }

        if ($user->role === 'agent') {
            return $this->agentDashboard($user);
        }

        return $this->buyerDashboard($user);
    }

    /**
     * Buyer dashboard — shows favorites, recent views, visits
     */
    private function buyerDashboard(User $user)
    {
        $stats = [
            'favorites_count' => $user->favorites()->count(),
            'visits_count'    => $user->propertyVisits()->count(),
            'reviews_count'   => $user->reviews()->count(),
        ];

        $recentlyViewed = RecentlyViewed::where('user_id', $user->id)
            ->with('property:id,title,slug,price,address,property_type,listing_type')
            ->latest('viewed_at')
            ->limit(5)
            ->get();

        $upcomingVisits = $user->propertyVisits()
            ->with('property:id,title,slug,address')
            ->where('visit_date', '>=', now()->toDateString())
            ->whereIn('status', ['pending', 'confirmed'])
            ->orderBy('visit_date')
            ->limit(5)
            ->get();

        return view('dashboard', compact('stats', 'recentlyViewed', 'upcomingVisits'));
    }

    /**
     * Agent dashboard — shows properties, leads, tasks, revenue
     */
    private function agentDashboard(User $user)
    {
        $stats = [
            'properties_count' => Property::where('user_id', $user->id)->count(),
            'leads_count'      => Lead::where('user_id', $user->id)->count(),
            'tasks_count'      => Task::where('user_id', $user->id)->where('status', 'pending')->count(),
            'total_revenue'    => Lead::where('user_id', $user->id)
                                    ->where('status', 'closed')
                                    ->sum('offered_price') * 0.03,
        ];

        $recent_leads = Lead::where('user_id', $user->id)
            ->with('property:id,title,slug')
            ->latest()
            ->limit(5)
            ->get();

        $tasks = Task::where('user_id', $user->id)
            ->where('status', 'pending')
            ->where('due_date', '>=', now())
            ->orderBy('due_date')
            ->limit(5)
            ->get();



        // Actually get visits where this agent is the property owner
        $upcomingVisits = \App\Models\PropertyVisit::where('agent_id', $user->id)
            ->whereIn('status', ['pending', 'confirmed'])
            ->where('visit_date', '>=', now()->toDateString())
            ->with(['user:id,name', 'property:id,title,slug'])
            ->orderBy('visit_date')
            ->limit(5)
            ->get();

        // Pass agent-specific view variables
        $recentlyViewed = collect(); // agents don't need this
        return view('dashboard', compact('stats', 'recent_leads', 'tasks', 'upcomingVisits', 'recentlyViewed'));
    }

    /**
     * Agent Performance Dashboard (N+1 FIXED — uses aggregated queries)
     */
    public function performance()
    {
        $user = auth()->user();

        // PERFORMANCE FIX: Use single aggregated queries instead of N+1 loops
        $monthlyData = Lead::where('user_id', $user->id)
            ->where('created_at', '>=', now()->subMonths(12))
            ->select(
                DB::raw("DATE_FORMAT(created_at, '%Y-%m') as month_key"),
                DB::raw("DATE_FORMAT(created_at, '%b %Y') as month_label"),
                DB::raw('COUNT(*) as leads'),
                DB::raw("SUM(CASE WHEN status = 'closed' THEN 1 ELSE 0 END) as closed"),
                DB::raw("SUM(CASE WHEN status = 'closed' THEN offered_price * 0.03 ELSE 0 END) as revenue")
            )
            ->groupBy('month_key', 'month_label')
            ->orderBy('month_key')
            ->get()
            ->map(function ($row) {
                return [
                    'month'           => $row->month_label,
                    'leads'           => $row->leads,
                    'closed'          => $row->closed,
                    'revenue'         => round($row->revenue, 2),
                    'conversion_rate' => $row->leads > 0
                        ? round(($row->closed / $row->leads) * 100, 1) : 0,
                ];
            })->toArray();

        // Pipeline — single query
        $pipelineRaw = Lead::where('user_id', $user->id)
            ->select('status', DB::raw('COUNT(*) as count'))
            ->groupBy('status')
            ->pluck('count', 'status');

        $pipeline = [
            'new'         => $pipelineRaw['new'] ?? 0,
            'contacted'   => $pipelineRaw['contacted'] ?? 0,
            'viewing'     => $pipelineRaw['viewing'] ?? 0,
            'negotiation' => $pipelineRaw['negotiation'] ?? 0,
            'closed'      => $pipelineRaw['closed'] ?? 0,
            'lost'        => $pipelineRaw['lost'] ?? 0,
        ];

        // Performance by type — single query with join
        $performanceByType = DB::table('properties')
            ->leftJoin('leads', 'properties.id', '=', 'leads.property_id')
            ->where('properties.user_id', $user->id)
            ->select(
                'properties.property_type as type',
                DB::raw('COUNT(leads.id) as leads'),
                DB::raw("SUM(CASE WHEN leads.status = 'closed' THEN 1 ELSE 0 END) as closed")
            )
            ->groupBy('properties.property_type')
            ->get()
            ->map(function ($row) {
                return [
                    'type'       => ucfirst($row->type),
                    'leads'      => $row->leads,
                    'closed'     => $row->closed,
                    'conversion' => $row->leads > 0
                        ? round(($row->closed / $row->leads) * 100, 1) : 0,
                ];
            });

        $topProperties = Property::where('user_id', $user->id)
            ->withCount('leads')
            ->withSum('leads as total_value', 'offered_price')
            ->orderBy('leads_count', 'desc')
            ->limit(5)
            ->get();

        $totalTasks        = Task::where('user_id', $user->id)->count();
        $completedTasks    = Task::where('user_id', $user->id)->where('status', 'completed')->count();
        $taskCompletionRate = $totalTasks > 0
            ? round(($completedTasks / $totalTasks) * 100, 1) : 0;

        return view('dashboard.performance', compact(
            'monthlyData', 'pipeline', 'performanceByType',
            'topProperties', 'taskCompletionRate'
        ));
    }

    /**
     * Agent Analytics Dashboard (N+1 FIXED)
     */
    public function analytics()
    {
        $user = auth()->user();

        $leadSources = [
            'website'      => Lead::where('user_id', $user->id)->where('notes', 'LIKE', '%website%')->count(),
            'referral'     => Lead::where('user_id', $user->id)->where('notes', 'LIKE', '%referral%')->count(),
            'social_media' => Lead::where('user_id', $user->id)->where('notes', 'LIKE', '%social%')->count(),
        ];
        $leadSources['other'] = Lead::where('user_id', $user->id)->count()
            - $leadSources['website'] - $leadSources['referral'] - $leadSources['social_media'];

        $avgResponseTime = Lead::where('user_id', $user->id)
            ->whereNotNull('contacted_at')
            ->select(DB::raw('AVG(TIMESTAMPDIFF(HOUR, created_at, contacted_at)) as avg_hours'))
            ->first()->avg_hours ?? 0;

        // Revenue by type — single query
        $revenueByTypeRaw = DB::table('properties')
            ->join('leads', 'properties.id', '=', 'leads.property_id')
            ->where('properties.user_id', $user->id)
            ->where('leads.status', 'closed')
            ->select(
                'properties.property_type',
                DB::raw('SUM(leads.offered_price * 0.03) as revenue')
            )
            ->groupBy('properties.property_type')
            ->pluck('revenue', 'property_type')
            ->toArray();

        $revenueByType = array_merge([
            'house'      => 0,
            'apartment'  => 0,
            'condo'      => 0,
            'land'       => 0,
            'commercial' => 0,
            'villa'      => 0,
            'townhouse'  => 0,
        ], $revenueByTypeRaw);

        $weeklyActivity = [];
        for ($i = 0; $i < 7; $i++) {
            $weeklyActivity[] = Lead::where('user_id', $user->id)
                ->whereRaw('DAYOFWEEK(created_at) = ?', [$i + 1])
                ->count();
        }

        $currentYear = now()->year;
        $lastYear    = $currentYear - 1;

        $currentYearLeads = Lead::where('user_id', $user->id)
            ->whereYear('created_at', $currentYear)->count();
        $lastYearLeads = Lead::where('user_id', $user->id)
            ->whereYear('created_at', $lastYear)->count();

        $leadsGrowth = $lastYearLeads > 0
            ? round((($currentYearLeads - $lastYearLeads) / $lastYearLeads) * 100, 1)
            : ($currentYearLeads > 0 ? 100 : 0);

        $pipelineRaw = Lead::where('user_id', $user->id)
            ->select('status', DB::raw('COUNT(*) as count'))
            ->groupBy('status')
            ->pluck('count', 'status');

        $pipeline = [
            'new'         => $pipelineRaw['new'] ?? 0,
            'contacted'   => $pipelineRaw['contacted'] ?? 0,
            'viewing'     => $pipelineRaw['viewing'] ?? 0,
            'negotiation' => $pipelineRaw['negotiation'] ?? 0,
            'closed'      => $pipelineRaw['closed'] ?? 0,
            'lost'        => $pipelineRaw['lost'] ?? 0,
        ];

        return view('dashboard.analytics', compact(
            'leadSources', 'avgResponseTime', 'revenueByType',
            'weeklyActivity', 'leadsGrowth', 'currentYearLeads', 'lastYearLeads', 'pipeline'
        ));
    }

    /**
     * Recently viewed properties.
     */
    public function recentlyViewed()
    {
        $properties = RecentlyViewed::where('user_id', auth()->id())
            ->with(['property' => fn($q) => $q->with('amenities')])
            ->latest('viewed_at')
            ->paginate(12);

        return view('dashboard.recently-viewed', compact('properties'));
    }
}