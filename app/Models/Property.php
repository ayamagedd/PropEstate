<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;
use Illuminate\Support\Facades\Cache;

class Property extends Model implements HasMedia
{
    use InteractsWithMedia, SoftDeletes;

    protected $fillable = [
        'user_id',
        'title',
        'slug',
        'description',
        'price',
        'bedrooms',
        'bathrooms',
        'area_sqft',
        'property_type',
        'listing_type',
        'status',
        'rejection_notes',
        'address',
        'latitude',
        'longitude',
        'year_built',
        'virtual_tour_url',
        'floor_plan_url',
        'is_featured',
        'approved_at',
        'views_count',
    ];

    protected $casts = [
        'price'       => 'decimal:2',
        'latitude'    => 'decimal:8',
        'longitude'   => 'decimal:8',
        'approved_at' => 'datetime',
        'is_featured' => 'boolean',
        'views_count' => 'integer',
    ];

    // ── Boot ──────────────────────────────────────────────────
    protected static function boot()
    {
        parent::boot();

        static::creating(function (Property $property) {
            if (empty($property->slug)) {
                $property->slug = static::generateUniqueSlug($property->title);
            }
            if (!isset($property->views_count)) {
                $property->views_count = 0;
            }
        });

        static::updating(function (Property $property) {
            if ($property->isDirty('title') && !$property->isDirty('slug')) {
                $property->slug = static::generateUniqueSlug($property->title, $property->id);
            }
        });
    }

    /**
     * Generate a unique slug from title.
     */
    protected static function generateUniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $slug = Str::slug($title);
        $original = $slug;
        $counter = 1;

        $query = static::withTrashed()->where('slug', $slug);
        if ($ignoreId) {
            $query->where('id', '!=', $ignoreId);
        }

        while ($query->exists()) {
            $slug = $original . '-' . $counter++;
            $query = static::withTrashed()->where('slug', $slug);
            if ($ignoreId) {
                $query->where('id', '!=', $ignoreId);
            }
        }

        return $slug;
    }

    /**
     * Use slug for route model binding.
     */
    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    // ── Search scope ──────────────────────────────────────────
    /**
     * Full-text search on property attributes.
     *
     * On MySQL the scope uses the FULLTEXT index over
     * (title, description, address) in BOOLEAN MODE, so:
     *   - "garden pool"     → properties matching BOTH garden AND pool
     *   - "luxury -studio"  → luxury but NOT studio
     *   - "villa*"          → prefix match (villas, village, …)
     *   - "\"central park\"" → exact phrase
     * Results are ordered by MATCH() relevance.
     *
     * On SQLite / Postgres (test envs, no FULLTEXT) we fall back to
     * LIKE across the same columns + numeric attribute matches.
     */
    public function scopeSearch($query, $term)
    {
        $term = is_string($term) ? trim($term) : '';
        if ($term === '') return $query;

        $driver = $query->getModel()->getConnection()->getDriverName();

        if ($driver === 'mysql' || $driver === 'mariadb') {
            // Append * to each bare word for prefix matching, leave quoted
            // phrases / operators (+, -, ~, ", *) alone.
            $boolean = preg_replace_callback(
                '/(?<![\+\-\~"\*])\b([A-Za-z0-9]{2,})\b(?![\*"])/u',
                fn ($m) => $m[1] . '*',
                $term
            );

            return $query->whereRaw(
                    "MATCH(title, description, address) AGAINST (? IN BOOLEAN MODE)",
                    [$boolean]
                )
                ->orderByRaw(
                    "MATCH(title, description, address) AGAINST (? IN BOOLEAN MODE) DESC",
                    [$boolean]
                );
        }

        // Portable fallback (used by tests on SQLite).  Splits the search
        // term on whitespace and requires every token to appear in any of
        // the searchable fields.  Also matches integer tokens against
        // bedrooms / bathrooms / area_sqft so "3 bedroom cairo" works.
        $tokens = preg_split('/\s+/', $term, -1, PREG_SPLIT_NO_EMPTY);

        return $query->where(function ($outer) use ($tokens) {
            foreach ($tokens as $tok) {
                $outer->where(function ($q) use ($tok) {
                    $q->where('title',       'LIKE', "%{$tok}%")
                      ->orWhere('description','LIKE', "%{$tok}%")
                      ->orWhere('address',    'LIKE', "%{$tok}%");
                    if (is_numeric($tok)) {
                        $n = (int) $tok;
                        $q->orWhere('bedrooms',  $n)
                          ->orWhere('bathrooms', $n)
                          ->orWhere('area_sqft', '>=', $n);
                    }
                });
            }
        });
    }

    // ── Filter scopes ─────────────────────────────────────────
    public function scopePriceRange($query, $min, $max)
    {
        if ($min) $query->where('price', '>=', $min);
        if ($max) $query->where('price', '<=', $max);
        return $query;
    }

    public function scopeAreaRange($query, $min, $max)
    {
        if ($min) $query->where('area_sqft', '>=', $min);
        if ($max) $query->where('area_sqft', '<=', $max);
        return $query;
    }

    public function scopeBedrooms($query, $bedrooms)
    {
        if ($bedrooms) return $query->where('bedrooms', $bedrooms);
        return $query;
    }

    public function scopePropertyType($query, $type)
    {
        if ($type) return $query->where('property_type', $type);
        return $query;
    }

    public function scopeListingType($query, $type)
    {
        if ($type) return $query->where('listing_type', $type);
        return $query;
    }

    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }

    // BUG FIX: was where('status','approved')->where('status','!=','sold') — contradictory
    public function scopeAvailable($query)
    {
        return $query->whereIn('status', ['approved']);
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    // ── Geospatial scope ──────────────────────────────────────
    public function scopeWithinRadius($query, $lat, $lng, $radiusKm = 10)
    {
        return $query->whereRaw(
            "6371 * acos(cos(radians(?)) * cos(radians(latitude)) * cos(radians(longitude) - radians(?)) + sin(radians(?)) * sin(radians(latitude))) <= ?",
            [$lat, $lng, $lat, $radiusKm]
        );
    }

    // ── Relationships ─────────────────────────────────────────
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function leads()
    {
        return $this->hasMany(Lead::class);
    }

    public function tasks()
    {
        return $this->hasManyThrough(Task::class, Lead::class);
    }

    public function amenities()
    {
        return $this->belongsToMany(Amenity::class, 'property_amenity', 'property_id', 'amenity_id')
            ->withTimestamps();
    }

    public function favorites()
    {
        return $this->hasMany(Favorite::class);
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    public function approvedReviews()
    {
        return $this->hasMany(Review::class)->where('is_approved', true);
    }

    public function visits()
    {
        return $this->hasMany(PropertyVisit::class);
    }

    public function reports()
    {
        return $this->hasMany(PropertyReport::class);
    }

    // ── Media ─────────────────────────────────────────────────
    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('gallery')
            ->useDisk('public');
    }

    public function registerMediaConversions(?Media $media = null): void
    {
        // Only register conversions when an image driver is available; on
        // bare-bones dev boxes without GD/Imagick we skip silently rather
        // than fatal-erroring during upload.
        if (!extension_loaded('gd') && !extension_loaded('imagick')) {
            return;
        }

        $this->addMediaConversion('thumb')
            ->width(300)->height(200)
            ->sharpen(10)
            ->nonQueued();

        $this->addMediaConversion('card')
            ->width(640)->height(420)
            ->nonQueued();

        $this->addMediaConversion('large')
            ->width(1600)->height(1200)
            ->nonQueued();
    }

    // ── Mortgage & ROI ────────────────────────────────────────
    public function calculateMonthlyPayment($downPaymentPercent = 20, $interestRate = 5, $years = 30)
    {
        $downPayment = $this->price * ($downPaymentPercent / 100);
        $loanAmount = $this->price - $downPayment;
        $monthlyRate = ($interestRate / 100) / 12;
        $months = $years * 12;

        if ($interestRate == 0) {
            return $months > 0 ? $loanAmount / $months : 0;
        }

        return $loanAmount * ($monthlyRate * pow(1 + $monthlyRate, $months)) / (pow(1 + $monthlyRate, $months) - 1);
    }

    public function calculateROI($downPaymentPercent = 20, $monthlyRent = null)
    {
        $downPayment = $this->price * ($downPaymentPercent / 100);
        $estimatedRent = $monthlyRent ?? ($this->price * 0.005);
        $annualRentalIncome = $estimatedRent * 12;
        $monthlyMortgage = $this->calculateMonthlyPayment();
        $annualMortgageCost = $monthlyMortgage * 12;
        $annualCashFlow = $annualRentalIncome - $annualMortgageCost;

        if ($downPayment > 0) {
            return round(($annualCashFlow / $downPayment) * 100, 2);
        }
        return 0;
    }

    // ── Accessors ─────────────────────────────────────────────
    public function getAverageRatingAttribute()
    {
        return $this->approvedReviews()->avg('rating') ?? 0;
    }

    public function getReviewCountAttribute()
    {
        return $this->approvedReviews()->count();
    }

    public function getFavoritesCountAttribute()
    {
        return $this->favorites()->count();
    }

    public function getFullAddressAttribute()
    {
        return $this->address;
    }

    public function getUrlAttribute()
    {
        return route('properties.show', $this->slug);
    }

    public function getFormattedPriceAttribute()
    {
        return '$' . number_format($this->price, 0);
    }

    public function getPricePerSqftAttribute()
    {
        if ($this->area_sqft > 0) {
            return round($this->price / $this->area_sqft, 2);
        }
        return 0;
    }

    public function getMainImageAttribute()
    {
        $media = $this->getFirstMedia('gallery');
        if ($media) {
            return $media->getUrl();
        }
        return asset('images/no-image.jpg');
    }

    public function getImagesAttribute()
    {
        return $this->getMedia('gallery');
    }

    public function getPropertyTypeLabelAttribute()
    {
        $types = [
            'house'      => 'House',
            'apartment'  => 'Apartment',
            'condo'      => 'Condo',
            'land'       => 'Land',
            'commercial' => 'Commercial',
            'villa'      => 'Villa',
            'townhouse'  => 'Townhouse',
        ];
        return $types[$this->property_type] ?? ucfirst($this->property_type);
    }

    public function getListingTypeLabelAttribute()
    {
        $types = [
            'sale' => 'For Sale',
            'rent' => 'For Rent',
        ];
        return $types[$this->listing_type] ?? ucfirst($this->listing_type ?? 'sale');
    }

    public function getStatusLabelAttribute()
    {
        $statuses = [
            'pending'  => 'Pending Approval',
            'approved' => 'Approved',
            'rejected' => 'Rejected',
            'sold'     => 'Sold',
            'rented'   => 'Rented',
            'draft'    => 'Draft',
        ];
        return $statuses[$this->status] ?? ucfirst($this->status);
    }
}