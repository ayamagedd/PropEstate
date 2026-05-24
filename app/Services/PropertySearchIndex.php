<?php

namespace App\Services;

use App\Models\Property;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

/**
 * Lightweight, cache-backed search index for approved properties.
 *
 * Each property gets a denormalised, lower-cased "document" stored under the
 * key `search_index:property:{id}`, plus an entry in the master list
 * `search_index:properties`.  Updates are O(1) and there's no external
 * dependency (Algolia / Elasticsearch / Scout) required — but the schema
 * mirrors what a Scout custom engine would emit, so swapping in Scout later
 * is a drop-in change.
 */
class PropertySearchIndex
{
    public const MASTER_KEY = 'search_index:properties';

    public function documentKey(int $propertyId): string
    {
        return "search_index:property:{$propertyId}";
    }

    public function index(Property $property): void
    {
        $doc = $this->toDocument($property);

        Cache::forever($this->documentKey($property->id), $doc);

        $ids = Cache::get(self::MASTER_KEY, []);
        if (!in_array($property->id, $ids, true)) {
            $ids[] = $property->id;
            Cache::forever(self::MASTER_KEY, $ids);
        }

        Log::info("Search index: indexed property #{$property->id}");
    }

    public function remove(int $propertyId): void
    {
        Cache::forget($this->documentKey($propertyId));
        $ids = Cache::get(self::MASTER_KEY, []);
        Cache::forever(self::MASTER_KEY, array_values(array_diff($ids, [$propertyId])));
    }

    /**
     * Build the denormalised document.  This is the canonical schema; keep
     * docs/search-index-schema.md in sync.
     */
    public function toDocument(Property $property): array
    {
        return [
            'id'            => $property->id,
            'slug'          => $property->slug,
            'title'         => mb_strtolower((string) $property->title),
            'description'   => mb_strtolower(strip_tags((string) $property->description)),
            'address'       => mb_strtolower((string) $property->address),
            'price'         => (float) $property->price,
            'bedrooms'      => (int)   $property->bedrooms,
            'bathrooms'     => (int)   $property->bathrooms,
            'area_sqft'     => (int)   $property->area_sqft,
            'property_type' => $property->property_type,
            'listing_type'  => $property->listing_type,
            'latitude'      => (float) $property->latitude,
            'longitude'     => (float) $property->longitude,
            'amenities'     => $property->relationLoaded('amenities')
                                  ? $property->amenities->pluck('name')->map(fn ($n) => mb_strtolower($n))->all()
                                  : [],
            'indexed_at'    => now()->toIso8601String(),
        ];
    }
}
