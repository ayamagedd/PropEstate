# Search Index Schema

PropEstate ships with a lightweight, cache-backed property index that mirrors
the shape of a Scout/Algolia document so swapping in an external engine later
is a drop-in change.

## Storage

| Key                                 | Type   | Purpose                              |
| ----------------------------------- | ------ | ------------------------------------ |
| `search_index:properties`           | array  | Master list of indexed property IDs  |
| `search_index:property:{id}`        | array  | Denormalised document for property `{id}` |

Implemented by `app/Services/PropertySearchIndex.php`. Default backend is the
Laravel cache (Redis in production, file in dev). Documents are written with
`Cache::forever` and re-emitted on every status-change to `approved`.

## Document fields

| Field           | Type     | Notes                                        |
| --------------- | -------- | -------------------------------------------- |
| `id`            | int      | Primary key                                  |
| `slug`          | string   | URL slug                                     |
| `title`         | string   | Lower-cased for case-insensitive match       |
| `description`   | string   | HTML stripped, lower-cased                   |
| `address`       | string   | Lower-cased                                  |
| `price`         | float    | USD                                          |
| `bedrooms`      | int      |                                              |
| `bathrooms`     | int      |                                              |
| `area_sqft`     | int      |                                              |
| `property_type` | string   | `house|apartment|condo|land|commercial|villa|townhouse` |
| `listing_type`  | string   | `sale|rent`                                  |
| `latitude`      | float    | WGS-84                                       |
| `longitude`     | float    | WGS-84                                       |
| `amenities`     | string[] | Lower-cased amenity names                    |
| `indexed_at`    | iso8601  | When the document was written                |

## Triggers

- `PropertyObserver::updated()` fires `PropertySearchIndex::index()` whenever
  a property transitions to `status = approved`.
- `PropertyObserver::deleted()` calls `PropertySearchIndex::remove()`.

Both run inline; if you wire up Algolia/Scout later, move the calls into a
queued listener bound to the `PropertyApproved` event (already dispatched
from the observer).

## Migrating to Laravel Scout

1. `composer require laravel/scout` and an engine driver (e.g.
   `algolia/algoliasearch-client-php`).
2. Add `use Searchable;` to `App\Models\Property`.
3. Implement `toSearchableArray()` returning the same fields as
   `PropertySearchIndex::toDocument()`.
4. Replace the observer's `index()` / `remove()` calls with `$property->searchable()` /
   `$property->unsearchable()`.
5. Remove the `Cache`-based implementation.

## Querying

Today the search engine is the LIKE-based `Property::scopeSearch()` against
the (title, description, address) fulltext index. The cache index is used
for cache invalidation correctness and as a future drop-in target. Once
Scout is wired up, switch `PropertyController::buildQuery()` to
`Property::search($term)` instead of `scopeSearch`.
