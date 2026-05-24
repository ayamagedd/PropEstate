<?php

namespace App\Http\Controllers;

use App\Models\Property;
use App\Models\Amenity;
use App\Models\RecentlyViewed;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Log;

class PropertyController extends Controller
{
    // ── Public Listings ────────────────────────────────────────
    public function index(Request $request)
    {
        try {
            if (!Schema::hasTable('properties')) {
                return view('properties.index', [
                    'properties' => new \Illuminate\Pagination\LengthAwarePaginator([], 0, 12),
                    'amenities'  => collect(),
                ]);
            }

            $version  = Cache::get('properties_index_version', 1);
            $cacheKey = 'properties_v' . $version . '_' . md5($request->fullUrl());

            // Only cache non-filtered requests for 5 minutes
            if (!$request->hasAny(['search','min_price','max_price','min_area','max_area','bedrooms','bathrooms','property_type','listing_type','lat','lng','amenities'])) {
                $properties = Cache::remember($cacheKey, 300, fn() => $this->buildQuery($request)->paginate(12));
            } else {
                $properties = $this->buildQuery($request)->paginate(12);
            }

            $amenities = Cache::remember('all_amenities', 3600, fn() => Amenity::all());

            if ($request->ajax()) {
                return response()->json($properties);
            }

            return view('properties.index', compact('properties', 'amenities'));
        } catch (\Exception $e) {
            Log::error('Property listing error: ' . $e->getMessage());
            $properties = new \Illuminate\Pagination\LengthAwarePaginator([], 0, 12);
            $amenities  = collect();
            return view('properties.index', compact('properties', 'amenities'));
        }
    }

    private function buildQuery(Request $request)
    {
        $query = Property::with(['user', 'amenities'])->where('status', 'approved');

        if ($request->filled('search')) {
            // Uses the FULLTEXT scope on Property (MySQL boolean-mode index
            // over title/description/address) with relevance-ordered
            // results.  Falls back to multi-word LIKE on SQLite.
            $query->search($request->search);
        }

        if ($request->filled('min_price'))     $query->where('price', '>=', $request->min_price);
        if ($request->filled('max_price'))     $query->where('price', '<=', $request->max_price);
        if ($request->filled('min_area'))      $query->where('area_sqft', '>=', $request->min_area);
        if ($request->filled('max_area'))      $query->where('area_sqft', '<=', $request->max_area);
        if ($request->filled('bedrooms'))      $query->where('bedrooms', '>=', (int) $request->bedrooms);
        if ($request->filled('bathrooms'))     $query->where('bathrooms', '>=', (int) $request->bathrooms);
        if ($request->filled('property_type')) $query->where('property_type', $request->property_type);
        if ($request->filled('listing_type'))  $query->where('listing_type', $request->listing_type);
        if ($request->boolean('featured'))     $query->where('is_featured', true);

        if ($request->filled('lat') && $request->filled('lng')) {
            $query->withinRadius($request->lat, $request->lng, $request->input('radius', 10));
        }

        // Advanced amenities filter: property must have ALL selected amenities
        $amenityIds = array_values(array_filter(
            (array) $request->input('amenities', []),
            'is_numeric'
        ));
        if (!empty($amenityIds)) {
            $amenityIds = array_map('intval', $amenityIds);
            foreach ($amenityIds as $aid) {
                $query->whereHas('amenities', function ($q) use ($aid) {
                    $q->where('amenities.id', $aid);
                });
            }
        }

        // When the user supplied a search term, preserve the relevance
        // ordering produced by the FULLTEXT scope unless they explicitly
        // picked a different sort field.
        $allowed = ['created_at','price','area_sqft','bedrooms','views_count'];
        if ($request->filled('sort_by') && in_array($request->sort_by, $allowed)) {
            $sortDir = $request->sort_order === 'asc' ? 'asc' : 'desc';
            $query->reorder($request->sort_by, $sortDir);
        } elseif (!$request->filled('search')) {
            $query->orderBy('created_at', 'desc');
        }

        return $query;
    }

    // ── Create (agent/admin only — enforced by middleware) ─────
    public function create()
    {
        $amenities = Amenity::all();
        return view('properties.create', compact('amenities'));
    }

    // ── Store ──────────────────────────────────────────────────
    public function store(Request $request)
    {
        $validated = $this->validateProperty($request);
        $validated['user_id'] = auth()->id();
        $validated['status']  = 'pending';

        DB::beginTransaction();
        try {
            $property = Property::create($validated);

            if ($request->has('amenities')) {
                $property->amenities()->sync(
                    array_filter($request->amenities, 'is_numeric')
                );
            }

            if ($request->hasFile('images')) {
                foreach ($request->file('images') as $image) {
                    $property->addMedia($image)->toMediaCollection('gallery');
                }
            }

            DB::commit();

            return redirect()->route('dashboard.properties')
                ->with('success', 'Property submitted for approval successfully!');
        } catch (\Exception $e) {
            DB::rollback();
            Log::error('Property creation failed: ' . $e->getMessage(), [
                'exception' => $e,
                'input' => $request->except(['images', '_token']),
            ]);
            $msg = config('app.debug')
                ? 'Error creating property: ' . $e->getMessage()
                : 'Error creating property. Please try again.';
            return back()->withInput()->with('error', $msg);
        }
    }

    // ── Show (with IDOR protection) ───────────────────────────
    public function show($slug)
    {
        $property = Property::with(['user', 'amenities', 'approvedReviews.user'])
            ->where('slug', $slug)
            ->firstOrFail();

        // SECURITY: Only show approved properties to public.
        // Owner and admin can view any status.
        $user = auth()->user();
        if ($property->status !== 'approved') {
            if (!$user || ($user->id !== $property->user_id && !$user->is_admin)) {
                abort(404);
            }
        }

        // Increment view count (rate-limited per session to prevent abuse)
        $sessionKey = 'viewed_property_' . $property->id;
        if (!session()->has($sessionKey)) {
            $property->increment('views_count');
            session()->put($sessionKey, true);
        }

        // Track recently viewed for authenticated users
        if ($user) {
            RecentlyViewed::updateOrCreate(
                ['user_id' => $user->id, 'property_id' => $property->id],
                ['viewed_at' => now()]
            );
        }

        $monthlyPayment = $property->calculateMonthlyPayment();

        $similarProperties = Cache::remember("similar_{$property->id}", 300, function () use ($property) {
            return Property::where('status', 'approved')
                ->where('id', '!=', $property->id)
                ->where(function ($q) use ($property) {
                    $q->where('property_type', $property->property_type)
                      ->orWhereBetween('price', [$property->price * 0.7, $property->price * 1.3]);
                })
                ->limit(3)->get();
        });

        $isFavorited = $user ? $user->hasFavorited($property) : false;

        return view('properties.show', compact(
            'property', 'monthlyPayment', 'similarProperties', 'isFavorited'
        ));
    }

    // ── Edit (ownership enforced) ─────────────────────────────
    public function edit($slug)
    {
        $property = Property::where('slug', $slug)->firstOrFail();

        // Authorization: only owner or admin
        if (auth()->id() !== $property->user_id && !auth()->user()->is_admin) {
            abort(403);
        }

        $amenities = Amenity::all();
        return view('properties.edit', compact('property', 'amenities'));
    }

    // ── Update ─────────────────────────────────────────────────
    public function update(Request $request, $slug)
    {
        $property = Property::where('slug', $slug)->firstOrFail();

        // Authorization: only owner or admin
        if (auth()->id() !== $property->user_id && !auth()->user()->is_admin) {
            abort(403);
        }

        $validated = $this->validateProperty($request);

        DB::beginTransaction();
        try {
            $property->update($validated);

            if ($request->has('amenities')) {
                $property->amenities()->sync(
                    array_filter($request->amenities, 'is_numeric')
                );
            }

            // Remove images the agent ticked for deletion.  We only delete
            // media that actually belongs to *this* property — protects
            // against tampered form input pointing at another listing.
            $deleteIds = array_filter((array) $request->input('delete_images', []), 'is_numeric');
            if (!empty($deleteIds)) {
                $property->getMedia('gallery')
                    ->whereIn('id', array_map('intval', $deleteIds))
                    ->each(fn ($m) => $m->delete());
            }

            if ($request->hasFile('images')) {
                foreach ($request->file('images') as $image) {
                    $property->addMedia($image)->toMediaCollection('gallery');
                }
            }

            DB::commit();

            Cache::forget("property_{$property->id}");
            Cache::forget("similar_{$property->id}");

            return redirect()->route('dashboard.properties')
                ->with('success', 'Property updated successfully!');
        } catch (\Exception $e) {
            DB::rollback();
            Log::error('Property update failed: ' . $e->getMessage());
            return back()->with('error', 'Error updating property. Please try again.');
        }
    }

    // ── Destroy ────────────────────────────────────────────────
    public function destroy($slug)
    {
        $property = Property::where('slug', $slug)->firstOrFail();

        // Authorization: only owner or admin
        if (auth()->id() !== $property->user_id && !auth()->user()->is_admin) {
            abort(403);
        }

        DB::beginTransaction();
        try {
            $property->clearMediaCollection('gallery');
            $property->delete(); // Soft delete

            DB::commit();

            Cache::forget("property_{$property->id}");

            return redirect()->route('dashboard.properties')
                ->with('success', 'Property deleted successfully!');
        } catch (\Exception $e) {
            DB::rollback();
            Log::error('Property deletion failed: ' . $e->getMessage());
            return back()->with('error', 'Error deleting property. Please try again.');
        }
    }

    // ── My Properties (agent dashboard) ────────────────────────
    public function myProperties()
    {
        $uid        = auth()->id();
        $properties = Property::where('user_id', $uid)->with(['leads','amenities'])->latest()->paginate(10);

        $stats = [
            'total'    => Property::where('user_id', $uid)->count(),
            'pending'  => Property::where('user_id', $uid)->where('status','pending')->count(),
            'approved' => Property::where('user_id', $uid)->where('status','approved')->count(),
            'sold'     => Property::where('user_id', $uid)->where('status','sold')->count(),
        ];

        return view('dashboard.properties', compact('properties','stats'));
    }

    // ── Compare ────────────────────────────────────────────────
    public function compare(Request $request)
    {
        $ids = array_filter(explode(',', $request->input('ids', '')), 'is_numeric');
        $ids = array_slice(array_unique($ids), 0, 4);

        if (count($ids) < 2) {
            if ($request->ajax()) {
                return response()->json(['error' => 'Please select 2-4 properties to compare'], 422);
            }
            return back()->with('error', 'Please select 2-4 properties to compare');
        }

        $properties = Property::whereIn('id', $ids)
            ->where('status', 'approved')
            ->with('amenities')
            ->get();

        if ($request->ajax()) {
            return response()->json($properties);
        }

        return view('properties.compare', compact('properties'));
    }

    // ── Geospatial Search ──────────────────────────────────────
    public function geospatialSearch(Request $request)
    {
        $request->validate([
            'lat'     => 'nullable|numeric|between:-90,90',
            'lng'     => 'nullable|numeric|between:-180,180',
            'radius'  => 'nullable|numeric|min:0.1|max:100',
            'polygon' => 'nullable|array|min:3',
            'polygon.*.lat' => 'required_with:polygon|numeric|between:-90,90',
            'polygon.*.lng' => 'required_with:polygon|numeric|between:-180,180',
        ]);

        $query = Property::where('status', 'approved')
                         ->with(['user', 'amenities'])
                         ->select(['id','title','slug','price','bedrooms','bathrooms',
                                   'area_sqft','address','latitude','longitude',
                                   'property_type','listing_type','status','user_id','created_at']);

        if ($request->has('polygon') && count($request->polygon) >= 3) {
            $polygon = $request->polygon;

            $lats = array_column($polygon, 'lat');
            $lngs = array_column($polygon, 'lng');
            $query->whereBetween('latitude',  [min($lats), max($lats)])
                  ->whereBetween('longitude', [min($lngs), max($lngs)]);

            $candidates = $query->get();

            $properties = $candidates->filter(function ($p) use ($polygon) {
                return $this->pointInPolygon($p->latitude, $p->longitude, $polygon);
            })->values();

        } elseif ($request->filled('lat') && $request->filled('lng')) {
            $query->withinRadius($request->lat, $request->lng, $request->input('radius', 10));
            $properties = $query->get();
        } else {
            return response()->json(['error' => 'Provide either polygon or lat/lng/radius'], 422);
        }

        return response()->json($properties);
    }

    // ── Ray-casting point-in-polygon ───────────────────────────
    private function pointInPolygon(float $lat, float $lng, array $polygon): bool
    {
        $n       = count($polygon);
        $inside  = false;
        $j       = $n - 1;

        for ($i = 0; $i < $n; $i++) {
            $xi = (float)$polygon[$i]['lng'];
            $yi = (float)$polygon[$i]['lat'];
            $xj = (float)$polygon[$j]['lng'];
            $yj = (float)$polygon[$j]['lat'];

            if ((($yi > $lat) !== ($yj > $lat)) &&
                ($lng < ($xj - $xi) * ($lat - $yi) / ($yj - $yi) + $xi)) {
                $inside = !$inside;
            }
            $j = $i;
        }

        return $inside;
    }

    // ── Shared Validation ──────────────────────────────────────
    private function validateProperty(Request $request): array
    {
        return $request->validate([
            'title'           => 'required|string|max:255',
            'description'     => 'required|string|max:10000',
            'price'           => 'required|numeric|min:1|max:999999999',
            'bedrooms'        => 'nullable|integer|min:0|max:50',
            'bathrooms'       => 'nullable|integer|min:0|max:50',
            'area_sqft'       => 'required|integer|min:1|max:9999999',
            'property_type'   => 'required|in:house,apartment,condo,land,commercial',
            'listing_type'    => 'required|in:sale,rent',
            'address'         => 'required|string|max:500',
            'latitude'        => 'required|numeric|between:-90,90',
            'longitude'       => 'required|numeric|between:-180,180',
            'year_built'      => 'nullable|integer|min:1800|max:' . date('Y'),
            'virtual_tour_url'=> 'nullable|url|max:2048',
            'floor_plan_url'  => 'nullable|url|max:2048',
            'amenities'       => 'nullable|array',
            'amenities.*'     => 'integer|exists:amenities,id',
            'images'          => 'nullable|array|max:10',
            // Defence-in-depth on uploads:
            //   image       — getimagesize() must succeed (rejects e.g. a renamed .php)
            //   mimes       — file extension whitelist
            //   mimetypes   — *real* MIME sniffed from file bytes via fileinfo
            //   dimensions  — reject malformed images / tiny tracking pixels
            //   max:5120    — 5 MB hard cap
            'images.*'        => [
                'image',
                'mimes:jpeg,png,jpg,webp',
                'mimetypes:image/jpeg,image/png,image/webp',
                'dimensions:min_width=100,min_height=100,max_width=8000,max_height=8000',
                'max:5120',
            ],
        ]);
    }
}
