<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Property;
use App\Models\User;
use App\Models\Lead;
use App\Models\Task;
use App\Models\Amenity;
use App\Models\Review;
use App\Models\PropertyReport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_properties'    => Property::count(),
            'pending_properties'  => Property::where('status', 'pending')->count(),
            'approved_properties' => Property::where('status', 'approved')->count(),
            'rejected_properties' => Property::where('status', 'rejected')->count(),
            'sold_properties'     => Property::where('status', 'sold')->count(),
            'total_users'         => User::count(),
            'total_agents'        => User::where('role', 'agent')->count(),
            'total_leads'         => Lead::count(),
            'new_leads'           => Lead::where('status', 'new')->count(),
            'closed_leads'        => Lead::where('status', 'closed')->count(),
            'total_tasks'         => Task::count(),
            'pending_tasks'       => Task::where('status', 'pending')->count(),
            'total_revenue'       => Lead::where('status', 'closed')->sum('offered_price') * 0.03,
            'pending_reviews'     => Review::pending()->count(),
            'pending_reports'     => PropertyReport::pending()->count(),
            'agent_applications'  => User::whereNotNull('agent_application')->count(),
        ];

        // Monthly revenue chart data
        $monthlyRevenue = [];
        for ($i = 5; $i >= 0; $i--) {
            $month = now()->subMonths($i);
            $revenue = Lead::where('status', 'closed')
                ->whereYear('closed_at', $month->year)
                ->whereMonth('closed_at', $month->month)
                ->sum('offered_price') * 0.03;

            $monthlyRevenue[] = [
                'month'   => $month->format('M Y'),
                'revenue' => $revenue
            ];
        }

        // Properties by type
        $propertiesByType = Property::select('property_type', DB::raw('COUNT(*) as count'))
            ->groupBy('property_type')
            ->pluck('count', 'property_type')
            ->toArray();

        $recentProperties = Property::with('user')
            ->latest()->take(10)->get();

        $pendingProperties = Property::with('user')
            ->where('status', 'pending')
            ->latest()->take(10)->get();

        $recentLeads = Lead::with(['property', 'user'])
            ->latest()->take(10)->get();

        $topAgents = User::where('role', 'agent')
            ->withCount(['properties', 'leads'])
            ->withSum('leads as total_sales', 'offered_price')
            ->orderBy('leads_count', 'desc')
            ->take(5)->get();

        $recentUsers = User::latest()->take(10)->get();

        return view('admin.dashboard', compact(
            'stats', 'monthlyRevenue', 'propertiesByType',
            'recentProperties', 'pendingProperties', 'recentLeads',
            'topAgents', 'recentUsers'
        ));
    }

    // ── Properties ────────────────────────────────────────────
    public function properties()
    {
        $properties = Property::with('user')->latest()->paginate(20);
        return view('admin.properties.index', compact('properties'));
    }

    public function propertyShow($id)
    {
        $property = Property::with(['user', 'leads', 'reviews', 'reports'])->findOrFail($id);
        return view('admin.properties.show', compact('property'));
    }

    public function propertyCreate()
    {
        $agents = User::where('role', 'agent')->orWhere('is_admin', true)->get();
        $amenities = Amenity::all();
        return view('admin.properties.create', compact('agents', 'amenities'));
    }

    public function propertyStore(Request $request)
    {
        $validated = $request->validate([
            'title'           => 'required|string|max:255',
            'description'     => 'required|string|max:10000',
            'price'           => 'required|numeric|min:0',
            'bedrooms'        => 'nullable|integer|min:0',
            'bathrooms'       => 'nullable|integer|min:0',
            'area_sqft'       => 'required|integer|min:1',
            'property_type'   => 'required|in:house,apartment,condo,land,commercial,villa,townhouse',
            'listing_type'    => 'required|in:sale,rent',
            'status'          => 'required|in:pending,approved,rejected,sold,draft',
            'address'         => 'required|string|max:500',
            'latitude'        => 'required|numeric|between:-90,90',
            'longitude'       => 'required|numeric|between:-180,180',
            'user_id'         => 'required|exists:users,id',
            'year_built'      => 'nullable|integer|min:1800|max:' . date('Y'),
            'virtual_tour_url'=> 'nullable|url',
            'floor_plan_url'  => 'nullable|url',
            'amenities'       => 'nullable|array',
            'amenities.*'     => 'integer|exists:amenities,id',
            'images.*'        => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120'
        ]);

        DB::beginTransaction();
        try {
            $property = Property::create($validated);

            if ($request->has('amenities')) {
                $property->amenities()->sync($request->amenities);
            }

            if ($request->hasFile('images')) {
                foreach ($request->file('images') as $image) {
                    $property->addMedia($image)->toMediaCollection('gallery');
                }
            }

            DB::commit();

            Log::info("Admin #{" . auth()->id() . "} created property #{$property->id}");

            return redirect()->route('admin.properties')
                ->with('success', 'Property created successfully!');
        } catch (\Exception $e) {
            DB::rollback();
            Log::error('Admin property creation failed: ' . $e->getMessage());
            return back()->with('error', 'Error creating property. Please try again.');
        }
    }

    public function propertyEdit($id)
    {
        $property = Property::with('amenities')->findOrFail($id);
        $agents = User::where('role', 'agent')->orWhere('is_admin', true)->get();
        $amenities = Amenity::all();
        return view('admin.properties.edit', compact('property', 'agents', 'amenities'));
    }

    public function propertyUpdate(Request $request, $id)
    {
        $property = Property::findOrFail($id);

        $validated = $request->validate([
            'title'           => 'required|string|max:255',
            'description'     => 'required|string|max:10000',
            'price'           => 'required|numeric|min:0',
            'bedrooms'        => 'nullable|integer|min:0',
            'bathrooms'       => 'nullable|integer|min:0',
            'area_sqft'       => 'required|integer|min:1',
            'property_type'   => 'required|in:house,apartment,condo,land,commercial,villa,townhouse',
            'listing_type'    => 'required|in:sale,rent',
            'status'          => 'required|in:pending,approved,rejected,sold,draft',
            'address'         => 'required|string|max:500',
            'latitude'        => 'required|numeric|between:-90,90',
            'longitude'       => 'required|numeric|between:-180,180',
            'user_id'         => 'required|exists:users,id',
            'year_built'      => 'nullable|integer|min:1800|max:' . date('Y'),
            'virtual_tour_url'=> 'nullable|url',
            'floor_plan_url'  => 'nullable|url',
            'amenities'       => 'nullable|array',
            'amenities.*'     => 'integer|exists:amenities,id',
            'images.*'        => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120'
        ]);

        DB::beginTransaction();
        try {
            $property->update($validated);

            if ($request->has('amenities')) {
                $property->amenities()->sync($request->amenities);
            }

            if ($request->hasFile('images')) {
                foreach ($request->file('images') as $image) {
                    $property->addMedia($image)->toMediaCollection('gallery');
                }
            }

            DB::commit();

            Log::info("Admin #{" . auth()->id() . "} updated property #{$property->id}");

            return redirect()->route('admin.properties')
                ->with('success', 'Property updated successfully!');
        } catch (\Exception $e) {
            DB::rollback();
            Log::error('Admin property update failed: ' . $e->getMessage());
            return back()->with('error', 'Error updating property. Please try again.');
        }
    }

    public function propertyDestroy($id)
    {
        try {
            $property = Property::findOrFail($id);
            $property->clearMediaCollection('gallery');
            $property->delete();

            Log::info("Admin #{" . auth()->id() . "} deleted property #{$id}");

            return redirect()->back()->with('success', 'Property deleted successfully!');
        } catch (\Exception $e) {
            Log::error('Admin property deletion failed: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Error deleting property. Please try again.');
        }
    }

    public function propertyDeleteImage($propertyId, $imageId)
    {
        try {
            $property = Property::findOrFail($propertyId);
            $media = $property->getMedia('gallery')->where('id', $imageId)->first();
            if ($media) {
                $media->delete();
            }
            return response()->json(['success' => true]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'error' => 'Failed to delete image.']);
        }
    }

    // ── Users ─────────────────────────────────────────────────
    public function users()
    {
        $users = User::latest()->paginate(20);
        return view('admin.users.index', compact('users'));
    }

    public function userMakeAdmin($id)
    {
        $user = User::findOrFail($id);

        // Prevent self-demotion
        if ($user->id === auth()->id()) {
            return redirect()->back()->with('error', 'You cannot modify your own role.');
        }

        $user->is_admin = true;
        $user->role = 'admin';
        $user->save();

        Log::warning("Admin #{" . auth()->id() . "} promoted user #{$id} to admin");

        return redirect()->back()->with('success', 'User is now an admin!');
    }

    public function userMakeAgent($id)
    {
        $user = User::findOrFail($id);

        if ($user->id === auth()->id()) {
            return redirect()->back()->with('error', 'You cannot modify your own role.');
        }

        $user->is_admin = false;
        $user->role = 'agent';
        $user->save();

        Log::info("Admin #{" . auth()->id() . "} changed user #{$id} to agent role");

        return redirect()->back()->with('success', 'User is now an agent!');
    }

    public function toggleUserActive($id)
    {
        $user = User::findOrFail($id);

        if ($user->id === auth()->id()) {
            return redirect()->back()->with('error', 'You cannot deactivate your own account.');
        }

        $user->update(['is_active' => !$user->is_active]);
        $status = $user->is_active ? 'activated' : 'deactivated';

        Log::warning("Admin #{" . auth()->id() . "} {$status} user #{$id}");

        return redirect()->back()->with('success', "User {$user->name} has been {$status}.");
    }

    public function approveAgentApplication($id)
    {
        $user = User::findOrFail($id);

        if (!$user->agent_application) {
            return redirect()->back()->with('error', 'No pending application found for this user.');
        }

        $application = json_decode($user->agent_application, true);
        $license     = trim((string) ($application['license_number'] ?? ''));

        // Reject duplicate licenses with a friendly message instead of a
        // 500 page.  The admin can ask the applicant to re-submit with a
        // valid license number.
        $clash = \App\Models\Agent::where('license_number', $license)
                                  ->where('user_id', '!=', $user->id)
                                  ->first();
        if ($clash) {
            return redirect()->back()->with(
                'error',
                "Cannot approve: license number '{$license}' is already used by another agent (user #{$clash->user_id})."
            );
        }

        \App\Models\Agent::updateOrCreate(
            ['user_id' => $user->id],
            [
                'agency_name'    => $application['agency_name'],
                'license_number' => $license,
                'phone'          => $application['phone'],
                'coverage_areas' => array_values(array_filter(array_map('trim', explode(',', $application['coverage_areas'])))),
            ]
        );

        $user->phone = $application['phone'] ?? $user->phone;
        $user->role  = 'agent';
        $user->agent_application = null;
        $user->save();

        Log::info("Admin #{" . auth()->id() . "} approved agent application for user #{$id}");

        return redirect()->back()->with('success', $user->name . ' has been approved as an agent.');
    }

    public function rejectAgentApplication($id)
    {
        $user = User::findOrFail($id);
        $user->agent_application = null;
        $user->save();

        Log::info("Admin #{" . auth()->id() . "} rejected agent application for user #{$id}");

        return redirect()->back()->with('success', $user->name . "'s agent application has been rejected.");
    }

    // ── Leads ─────────────────────────────────────────────────
    public function leads()
    {
        $leads = Lead::with(['property', 'user', 'candidates'])
            ->latest()
            ->paginate(20);

        $pendingCount = Lead::where('is_assigned', false)->count();

        return view('admin.leads.index', compact('leads', 'pendingCount'));
    }

    public function leadShow($id)
    {
        $lead = Lead::with(['property', 'user', 'tasks', 'candidates', 'assignedBy'])
            ->findOrFail($id);
        return view('admin.leads.show', compact('lead'));
    }

    /**
     * Assign an unassigned lead to one of its candidate agents.
     */
    public function assignLead(Request $request, $id)
    {
        $lead = Lead::with('candidates')->findOrFail($id);

        $request->validate(['user_id' => 'required|integer|exists:users,id']);

        // The chosen agent must actually be one of the lead's candidates —
        // can't reassign to a random user.
        if (!$lead->candidates->contains('id', (int) $request->user_id)) {
            return back()->with('error', 'That agent is not a candidate for this lead.');
        }

        $lead->update([
            'user_id'     => (int) $request->user_id,
            'is_assigned' => true,
            'assigned_at' => now(),
            'assigned_by' => auth()->id(),
        ]);

        Log::info("Admin #" . auth()->id() . " assigned lead #{$lead->id} → agent #{$request->user_id}");

        return back()->with('success', 'Lead assigned successfully.');
    }

    // ── Reviews Moderation ────────────────────────────────────
    public function reviews()
    {
        $reviews = Review::with(['user', 'property', 'agent'])
            ->latest()
            ->paginate(20);

        return view('admin.reviews.index', compact('reviews'));
    }

    public function approveReview($id)
    {
        $review = Review::findOrFail($id);
        $review->update(['is_approved' => true]);

        Log::info("Admin #{" . auth()->id() . "} approved review #{$id}");

        return redirect()->back()->with('success', 'Review approved!');
    }

    public function rejectReview($id)
    {
        $review = Review::findOrFail($id);
        $review->delete();

        Log::info("Admin #{" . auth()->id() . "} deleted review #{$id}");

        return redirect()->back()->with('success', 'Review removed.');
    }

    // ── Property Reports ──────────────────────────────────────
    public function reports()
    {
        $reports = PropertyReport::with(['user', 'property'])
            ->latest()
            ->paginate(20);

        return view('admin.reports.index', compact('reports'));
    }

    public function updateReport(Request $request, $id)
    {
        $report = PropertyReport::findOrFail($id);

        $request->validate([
            'status'      => 'required|in:reviewed,resolved,dismissed',
            'admin_notes' => 'nullable|string|max:1000',
        ]);

        $report->update([
            'status'      => $request->status,
            'admin_notes' => strip_tags($request->admin_notes ?? ''),
            'resolved_at' => in_array($request->status, ['resolved', 'dismissed']) ? now() : null,
        ]);

        Log::info("Admin #{" . auth()->id() . "} updated report #{$id} to status: {$request->status}");

        return redirect()->back()->with('success', 'Report updated.');
    }
}