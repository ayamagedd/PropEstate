# Google Maps Integration Guide

## 1. Get an API key

1. Go to [Google Cloud Console](https://console.cloud.google.com/) → APIs & Services → Credentials.
2. Create an API key.
3. Under **Library**, enable: **Maps JavaScript API**, **Places API**, **Drawing API**, **Geocoding API**.
4. Restrict the key:
   - **Application restriction**: HTTP referrers → add `localhost/*`, your prod domain (`https://propestate.example.com/*`).
   - **API restriction**: only the four APIs above.

## 2. Configure the app

Add to `.env`:

```ini
GOOGLE_MAPS_API_KEY=AIzaSy...
```

The config loader in `config/services.php` rejects the placeholder string
`your-google-maps-api-key` so dev environments without a real key won't try
to load the Maps SDK.

Expose the key to the frontend (already done in `resources/views/layouts/app.blade.php`):

```blade
<script>window.GOOGLE_MAPS_API_KEY = '{{ config('services.google.maps_api_key') }}';</script>
```

## 3. Loading the SDK

Loaded async per-page to avoid blocking. Pattern used in
`resources/views/properties/map-search.blade.php`:

```js
const s = document.createElement('script');
s.async = true; s.defer = true;
s.src = 'https://maps.googleapis.com/maps/api/js?key=' +
        encodeURIComponent(window.GOOGLE_MAPS_API_KEY) +
        '&libraries=places,drawing&callback=initMapSearch';
document.head.appendChild(s);
```

## 4. Polygon search round-trip

1. User toggles "Draw polygon" — `DrawingManager` enters POLYGON mode.
2. On `polygoncomplete`, the polygon path (lat/lng vertices) is captured.
3. On "Search", the page POSTs to `/api/properties/geosearch`:

   ```json
   { "polygon": [{"lat":30.04,"lng":31.23}, {"lat":30.05,"lng":31.24}, ...] }
   ```
4. Backend (`PropertyController@geospatialSearch`):
   - Validates ≥ 3 points, lat/lng ranges.
   - Bounding-box pre-filter on indexed `(latitude, longitude)`.
   - Ray-casting `pointInPolygon()` per candidate.
5. Response is a JSON array of approved properties — frontend renders markers
   + a result list.

## 5. Radius search

POST body:

```json
{ "lat": 30.04, "lng": 31.23, "radius": 5 }
```

Backend uses the `scopeWithinRadius` (Haversine in raw SQL). Radius is in
**km**, capped at 100.

## 6. Routes

| Method | URI                          | Purpose                                |
| ------ | ---------------------------- | -------------------------------------- |
| GET    | `/map-search`                | Interactive Google Maps polygon UI     |
| POST   | `/api/properties/geosearch`  | JSON polygon/radius search (60/min)    |

## 7. Quotas & costs

- The free `$200/month` Google Maps credit covers ~28K JS map loads.
- Cache the SDK by reusing the same `window.GOOGLE_MAPS_API_KEY` global —
  don't load the script twice on the same page.
- For high-traffic deployments, consider switching radius search to PostGIS
  / MySQL `ST_Distance_Sphere` (current Haversine works but lacks an index).

## 8. Troubleshooting

| Symptom | Fix |
| ------- | --- |
| "This page can't load Google Maps correctly." | Key is missing, restricted to wrong referrer, or billing not enabled. |
| `initMapSearch is not a function` | Script callback fired before page JS — make sure `window.initMapSearch = initMapSearch;` is in the page. |
| Polygon endpoint returns 422 | `polygon` array needs ≥ 3 items, each with numeric `lat` and `lng`. |
