# PropEstate — Discussion Prep

A one-stop cheat-sheet for the project discussion. Sections you can read top-to-bottom or jump into.

---

## 1. 30-Second Elevator Pitch

PropEstate is a Laravel 12 real-estate platform with three personas — **buyer**, **agent**, **admin**. Buyers browse approved listings, draw polygons on a Google Map to find properties in an area, compare up to 4 side-by-side, run a mortgage calculator (with balloon-payment support), and submit inquiries. Agents manage their listings (with image gallery via Spatie Media Library, 360° virtual tours via Pannellum, floor plans), get area-routed leads in a Kanban-style CRM, and receive email + Twilio SMS notifications via queued jobs. Admins approve listings, assign leads to one of several candidate agents covering the same area, and moderate reviews/reports.

---

## 2. Tech Stack

| Layer | Tech | Why |
|---|---|---|
| Framework | Laravel 12 | Routing, ORM, queues, mail, auth out of the box |
| Language | PHP 8.2 | Typed properties, enums, match, readonly |
| DB | MySQL 5.7+ (FULLTEXT) | FULLTEXT index for search |
| Cache / Queue | File (dev) / Redis-ready | `predis/predis ^3.4` already installed |
| Frontend | Blade + Bootstrap 5 + vanilla JS | No SPA complexity for this scope |
| Media | `spatie/laravel-medialibrary ^11.22` | Gallery + thumbnail conversions |
| Maps | Google Maps JS API (drawing + places libraries) | Polygon search |
| 360° | Pannellum (MIT, self-hosted) | True virtual tours, never blocked by browsers |
| SMS | Twilio REST API via `Illuminate\Support\Facades\Http` | No SDK dependency |
| Mail | SMTP (Gmail in dev) | Standard Laravel Mailable |

---

## 3. Laravel Core Concepts We Used

### 3.1 Routing
- File: [routes/web.php](routes/web.php)
- **Route grouping** by middleware: `Route::middleware(['auth','agent'])->group(…)`, `Route::middleware(['auth','admin'])->prefix('admin')->name('admin.')` — keeps URL prefixes, names, and access control DRY.
- **Route model binding** — `Property::getRouteKeyName()` returns `'slug'`, so `/properties/{slug}` automatically resolves to a Property.
- **Named routes** — every route has a name (`properties.show`, `admin.lead.assign`); URLs are built with `route('name', $params)` so refactors don't break Blade.
- **Throttle middleware** — `throttle:60,1`, `throttle:mortgage`, `throttle:leads`, `throttle:login`, `throttle:register` — rate limits per IP.
- **Route caching** in prod: `php artisan route:cache`.

### 3.2 Eloquent ORM
- Models in `app/Models/`: `Property`, `User`, `Lead`, `Agent`, `Task`, `Amenity`, `Favorite`, `Review`, `PropertyVisit`, `RecentlyViewed`, `PropertyReport`.
- **Relationships:**
  - 1-to-many: `User->properties()`, `User->leads()`, `Property->leads()`, `Property->reviews()`.
  - belongs-to: `Property->user()`, `Lead->property()`, `Lead->user()`, `Lead->assignedBy()`.
  - many-to-many: `Property->amenities()` (pivot `property_amenity`), `Lead->candidates()` (pivot `lead_candidates`).
  - has-many-through: `Property->tasks()` through Lead, `Agent->leads()` through Property.
- **Query scopes** ([app/Models/Property.php](app/Models/Property.php)): `scopeApproved`, `scopeAvailable`, `scopeFeatured`, `scopePriceRange`, `scopeAreaRange`, `scopeBedrooms`, `scopePropertyType`, `scopeListingType`, `scopeWithinRadius`, `scopeSearch`. Chainable, reusable, testable.
- **Accessors** (computed attributes): `getMainImageAttribute`, `getFormattedPriceAttribute`, `getPricePerSqftAttribute`, `getStatusLabelAttribute`.
- **Mutators** via the `creating`/`updating` boot hooks: auto-generates unique slug from title.
- **Mass-assignment protection** — `$fillable` on every model; `User` deliberately omits `is_admin` and `role` so a malicious registration payload can't elevate privilege.
- **Soft deletes** — Property uses `SoftDeletes` (recoverable with `withTrashed()->restore()`).
- **Casts** — `protected $casts` ensures `is_assigned` returns `bool`, `assigned_at` returns `Carbon`, `coverage_areas` returns `array` (JSON column).

### 3.3 Migrations & Schema
- 22 migrations in `database/migrations/`. Schema versioned in code, so the DB structure is reproducible on any machine.
- Examples:
  - `2026_05_07_143048_create_properties_table.php` — base schema with composite `(latitude, longitude)` index, FULLTEXT index on `(title, description, address)`.
  - `2026_05_13_000001_widen_property_url_columns.php` — column alteration (TEXT for long URLs).
  - `2026_05_13_000002_add_lead_assignment.php` — adds assignment columns + `lead_candidates` pivot.
  - `2026_05_13_000003_make_lead_user_id_nullable.php` — FK drop/recreate to allow NULL.
- Indexes: `(latitude, longitude)` for geosearch, `status`, `price`, FULLTEXT for search, plus performance indexes in `2026_05_10_100007_add_performance_indexes.php`.

### 3.4 Validation
- Inline `$request->validate([...])` in controllers — fail-fast with auto-flash to `back()->withErrors()` and `withInput()`.
- Image-upload defence-in-depth ([PropertyController::validateProperty()](app/Http/Controllers/PropertyController.php)):
  ```php
  'images.*' => ['image','mimes:jpeg,png,jpg,webp',
                 'mimetypes:image/jpeg,image/png,image/webp',
                 'dimensions:min_width=100,...,max_width=8000',
                 'max:5120']
  ```
  - `image` = getimagesize() must succeed → rejects renamed `.php`.
  - `mimes` = extension whitelist.
  - `mimetypes` = real MIME sniffed from file bytes via fileinfo — catches extension-spoofed uploads.
  - `dimensions` = blocks 1×1 tracking pixels / decompression-bomb sized images.

### 3.5 Middleware
- `app/Http/Middleware/`:
  - **SecurityHeaders** — sets CSP, X-Frame-Options, X-Content-Type-Options, Referrer-Policy, Permissions-Policy, HSTS.
  - **Admin** — `auth + is_admin == true`, else 403.
  - **Agent** — `auth + role == 'agent'`, else 403.
  - Built-in: `auth`, `guest`, `throttle`, `verified`, CSRF.

### 3.6 Service Container / Dependency Injection
- `app(LeadAssignmentService::class)` resolves singletons.
- Constructor injection in jobs/mailables: `public function __construct(public readonly Lead $lead) {}`.

### 3.7 Events & Listeners
- `App\Events\PropertyApproved` is dispatched from [PropertyObserver::updated()](app/Observers/PropertyObserver.php) when a property's status transitions to `approved`. Listeners can subscribe to send analytics, push notifications, etc.

### 3.8 Observers
- [PropertyObserver](app/Observers/PropertyObserver.php) — fires on every save/update/delete:
  - Invalidates per-property cache (`property_{id}`, `similar_{id}`, `all_amenities`).
  - Bumps `properties_index_version` so the paginated listings cache flushes too.
  - On status → approved: sends `PropertyApprovedMail`, updates `PropertySearchIndex`, fires `PropertyApproved` event.
  - On status → rejected: sends `PropertyRejectedMail`.
- Registered in `AppServiceProvider::boot()`.

### 3.9 Mailables
- `app/Mail/` — `LeadNotificationMail`, `PropertyApprovedMail`, `PropertyRejectedMail`.
- All `implements ShouldQueue` → automatically dispatched to the queue (`Mail::to($x)->send(new …)` enqueues).
- `$tries=3, $backoff=[30,120,300]` — retries on transient SMTP failure.
- Markdown templates in `resources/views/emails/`.

### 3.10 Queue System
- `QUEUE_CONNECTION=sync` in dev (runs jobs inline). Switch to `database` or `redis` in prod + `php artisan queue:work`.
- Custom queued job: [SendLeadSmsNotification](app/Jobs/SendLeadSmsNotification.php) — uses the Twilio REST API via `Http::asForm()->withBasicAuth(...)->post(...)`.

### 3.11 Caching
- File driver in dev, Redis-ready (`predis/predis` installed).
- `Cache::remember($key, $ttl, $callback)` for listings & similar properties.
- **Cache versioning** — paginated listings caches use key `properties_v{N}_{md5(url)}`. The observer increments `N` on every save, orphaning old keys without needing to enumerate them (works on file driver where there's no `Cache::tags()`).

### 3.12 Authentication & Authorization
- Laravel Breeze (sessions, hashed passwords, remember-me, CSRF, throttling).
- `Hash::make($password)` → bcrypt.
- Custom logic in [User](app/Models/User.php): `isAdmin()`, `isAgent()`, `isBuyer()`.
- Policies in `app/Policies/` (e.g. TaskPolicy) for fine-grained authorization.
- Authorization in controllers: `if (auth()->id() !== $property->user_id && !auth()->user()->is_admin) abort(403)`.

### 3.13 Blade Templating
- Layouts: `resources/views/layouts/app.blade.php` (public/agent), `layouts/admin.blade.php`.
- `@extends`, `@section`, `@yield`, `@stack`/`@push` (used for per-page scripts like Pannellum loader).
- `@once` directive — emits a block only once even if included multiple times.
- `@csrf`, `@method('PUT')` — CSRF token, HTTP method spoofing.
- Component-style partials (search filter sidebar, property card).
- XSS-safe by default — `{{ $x }}` HTML-escapes; only `{!! !!}` renders raw HTML (used carefully).

### 3.14 Testing
- PHPUnit, 22 unit tests pass. Highlights:
  - [tests/Unit/MortgageCalculationTest.php](tests/Unit/MortgageCalculationTest.php) — 0% interest, balloon payment, full down payment, large price, ROI, price-per-sqft edge cases.
  - [tests/Unit/GeospatialTest.php](tests/Unit/GeospatialTest.php) — point-in-polygon (inside/outside/edge cases, concave shapes, triangular shapes).
  - [tests/Unit/LeadAssignmentTest.php](tests/Unit/LeadAssignmentTest.php) — case insensitive matching, wildcard, loose substring containment, multi-agent picks.

### 3.15 Artisan
- `php artisan make:migration`, `make:model`, `make:controller`, `make:mail`, `make:job`, `make:observer`.
- `php artisan migrate`, `db:seed`, `tinker`, `route:list`, `queue:work`, `storage:link`, `config:clear`, `view:clear`, `cache:clear`.

---

## 4. Main Features — What & How

### 4.1 Property Listings with Image Gallery, Floor Plans, Virtual Tour
- **Schema**: Property has `virtual_tour_url`, `floor_plan_url` (TEXT after widening). Gallery via Spatie Media Library on the `gallery` collection.
- **Conversions** (Property.php) — `thumb` (300×200), `card` (640×420), `large` (1600×1200), guarded behind a check for `gd`/`imagick` so it doesn't fatal on bare envs.
- **Virtual Tour** — Pannellum 360° viewer rendered locally; remote panorama URLs routed through `PanoramaProxyController` (server-side fetch + same-origin re-serve) to bypass CORS.

### 4.2 Geospatial Search (Polygon + Radius)
- **Endpoint**: `POST /api/properties/geosearch` ([PropertyController::geospatialSearch](app/Http/Controllers/PropertyController.php)).
- **Polygon**: bounding-box pre-filter (uses the `(lat, lng)` index), then ray-casting `pointInPolygon()` in PHP — O(n×p) but with the bounding box, p is small.
- **Radius**: Haversine formula in raw SQL via `scopeWithinRadius`.
- **Frontend**: [resources/views/properties/map-search.blade.php](resources/views/properties/map-search.blade.php) — Google Maps DrawingManager for polygon + click-to-place radius point.

### 4.3 Agent CRM (Leads, Tasks, Pipeline)
- Lead pipeline: `new → contacted → viewing → negotiation → closed | lost` (enum on `leads.status`).
- Performance: total sales, total revenue, conversion rate, active listings (denormalised on `agents` table, plus computed on dashboard).
- Tasks: `app/Models/Task.php`, `due_date` cast to date, calendar view at `/tasks-calendar`.

### 4.4 Property Comparison (up to 4)
- `GET /compare?ids=1,2,3,4` — `PropertyController::compare()`.
- Server-side: `array_slice(..., 0, 4)` cap; only approved properties.
- Frontend: per-card "Add to compare" checkbox, sticky tray showing count, button enables at 2+, max 4.

### 4.5 Mortgage Calculator + ROI + Amortization + Balloon
- Endpoint: `POST /mortgage/calculate` ([MortgageController](app/Http/Controllers/MortgageController.php)), throttled `30/min`.
- **0% interest**: special case (`monthlyMortgage = loanAmount / months`) to avoid division-by-zero in the amortization formula.
- **Balloon payments**: optional `balloon_years`. The monthly payment is calculated over the full term (e.g. 30y), but the controller walks the schedule and returns `balloon_payment` = outstanding balance at the balloon-term mark. UI shows a yellow alert.
- **Amortization schedule**: generated up to 360 months for performance.
- **ROI**: cash-on-cash = annual cash flow / down payment, with break-even year.

### 4.6 Admin Approval Workflow + Rejection Notes
- `app/Http/Controllers/Admin/PropertyApprovalController.php` — index/approve/reject/bulkApprove.
- Rejection requires `rejection_notes` (validated, min 1, max 1000, `strip_tags`).
- Observer fires the approval/rejection email automatically.

### 4.7 Multi-Agent Lead Routing + Admin Assignment
- Each lead arrives **unassigned** (`is_assigned=false, user_id=NULL`).
- `LeadAssignmentService::secondaryAgentsForProperty()` finds every agent whose `coverage_areas` matches the property's city (exact, loose-substring, or `'*'` wildcard).
- A `lead_candidates` pivot is populated with the listing owner + every covering agent. They all see the lead **read-only** with an "Awaiting admin assignment" badge.
- Admin sees pending leads at `/admin/leads` with an inline "Assign to…" dropdown. On submit, the lead becomes `is_assigned=true`, `user_id=$chosen`, with `assigned_by` and `assigned_at` audit fields.
- `LeadController::updateStatus()` aborts 403 if the caller isn't the assigned agent.

### 4.8 Queued Notifications (Email + SMS)
- **Mailables** (`implements ShouldQueue`) handle the email side.
- **SMS** via `SendLeadSmsNotification` job — falls back through assigned agent → listing owner → first candidate with a phone.
- Twilio HTTP API directly (no SDK): `Http::asForm()->withBasicAuth($sid,$token)->post(...)`. Logs "dev mode" line if `TWILIO_ENABLED=false`.

### 4.9 Full-Text Search
- MySQL FULLTEXT index on `(title, description, address)` — created in the original migration.
- `Property::scopeSearch($term)` auto-detects driver:
  - MySQL → `MATCH(...) AGAINST(? IN BOOLEAN MODE)`, with `*` appended to bare words for prefix matching, `ORDER BY MATCH(...) DESC` for relevance ranking.
  - SQLite (test env) → multi-token LIKE + numeric matches on bedrooms/bathrooms/area.

### 4.10 Caching with Redis-Ready Invalidation
- `Cache::remember()` wraps listings & similar properties.
- Observer-driven invalidation, version counter (`properties_index_version`) for paginated listings.

### 4.11 Search Index (Scout-Style)
- `App\Services\PropertySearchIndex` — denormalised cache-backed document keyed by `search_index:property:{id}`. Updated by the observer on approval/deletion. Designed for easy swap to Algolia/Scout later.

### 4.12 SEO
- Per-page `meta_description`, `og_title`, `og_description`, `og_image` (uses main gallery image).
- Twitter card, robots meta.
- Two JSON-LD blocks on listings: **RealEstateListing** (name, price + currency + availability, address, geo, numberOfRooms, floorSize) and **BreadcrumbList**.
- `/sitemap.xml` generated dynamically from approved listings.
- Slug-based URLs.

---

## 5. Security — What We Did & Why

### 5.1 OWASP Top 10 Mitigations
- **A01 Broken Access Control** — every controller checks `auth()->id() === $property->user_id || $user->is_admin` before write. Admin and Agent middleware enforce role. Lead actions blocked until `is_assigned`.
- **A02 Cryptographic Failures** — passwords bcrypt-hashed (`Hash::make`), HTTPS in prod (HSTS header).
- **A03 Injection (SQL)** — every Eloquent query is parameter-bound. Raw query is one (`whereRaw` for Haversine) and uses bindings, not interpolation: `whereRaw("... <= ?", [$radius])`.
- **A03 Injection (XSS)** — Blade `{{ $x }}` escapes by default; `strip_tags()` applied on lead/buyer inputs before persisting; CSP `script-src` restricts inline JS sources.
- **A04 Insecure Design** — admin assignment requires the chosen agent to be in the lead's `candidates` set (can't assign to a random user even with a forged form).
- **A05 Security Misconfiguration** — explicit SecurityHeaders middleware, debug off in prod, secrets in `.env` (gitignored).
- **A06 Vulnerable Components** — Laravel 12 + Spatie are current; `composer audit` available.
- **A07 Authentication Failures** — login/register routes `throttle:login` and `throttle:register` prevent brute force; passwords hashed; sessions http-only & SameSite=lax.
- **A08 Software & Data Integrity** — CSRF tokens on every form (`@csrf`); admin actions logged via `Log::info("Admin #{...} approved property #{id}")`.
- **A09 Logging Failures** — Laravel's stack channel; `Log::warning` on suspicious events (failed mail, failed Twilio).
- **A10 SSRF** — Panorama proxy validates the URL (`http(s)` scheme only, denies private/loopback/link-local IPs via `FILTER_FLAG_NO_PRIV_RANGE`), 25 MB cap, 30s timeout.

### 5.2 Specific Defences

| Threat | Defence | File |
|---|---|---|
| Mass-assignment privilege escalation | `$fillable` omits `is_admin`, `role`; `$hidden` hides them on JSON serialisation | [app/Models/User.php](app/Models/User.php) |
| SQLi | All queries are parameter-bound (Eloquent + `[...]` bindings in `whereRaw`) | Everywhere |
| Stored XSS | `{{ }}` escapes; `strip_tags()` on free-text inputs (lead notes, rejection notes) | [LeadController.php](app/Http/Controllers/LeadController.php) |
| Reflected XSS | CSP `default-src 'self'` + whitelist for known CDNs | [SecurityHeaders.php](app/Http/Middleware/SecurityHeaders.php) |
| CSRF | `@csrf` directive + `VerifyCsrfToken` middleware on all POST/PUT/DELETE | Everywhere |
| Clickjacking | `X-Frame-Options: SAMEORIGIN` | SecurityHeaders |
| MIME sniffing | `X-Content-Type-Options: nosniff` | SecurityHeaders |
| Brute-force login | `throttle:login` (custom limiter, see `RouteServiceProvider`) | routes/web.php |
| File-upload exploits | 4-layer validation: image() + mimes + mimetypes + dimensions + size | validateProperty() |
| IDOR | Ownership checks before edit/delete; admin pending list uses slug not id | Everywhere |
| SSRF (panorama proxy) | Scheme allow-list + private-IP block | PanoramaProxyController |
| Open redirect | No raw `return redirect($request->next)` — always named routes or back() | Auth/Lead controllers |
| Session hijacking | `http_only` cookies, `SameSite=lax`, `SESSION_SECURE_COOKIE=true` in prod | .env / `config/session.php` |
| Trusted proxies | `App\Http\Middleware\TrustProxies` | Middleware |
| Sensitive data | `.env` gitignored, `MAIL_PASSWORD` only in env, Twilio token in env | .env |

### 5.3 Content Security Policy (lines verbatim from middleware)

```
default-src 'self';
script-src 'self' 'unsafe-inline' https://cdn.jsdelivr.net https://cdnjs.cloudflare.com https://maps.googleapis.com;
style-src  'self' 'unsafe-inline' https://cdn.jsdelivr.net https://fonts.googleapis.com https://cdnjs.cloudflare.com;
img-src    'self' data: http: https: blob:;
font-src   'self' https://fonts.gstatic.com https://cdnjs.cloudflare.com;
connect-src 'self' https://maps.googleapis.com https://maps.gstatic.com;
frame-src  'self' https://www.google.com;
object-src 'none';
base-uri   'self';
```

`'unsafe-inline'` for scripts is a known weakness — defensible because all inline JS is generated server-side from trusted data; in stricter prod we'd switch to nonce-based CSP.

---

## 6. Likely Discussion Questions + Crisp Answers

### Project Architecture
**Q: Walk me through the request lifecycle when a buyer submits an inquiry.**
A: Browser POSTs to `/leads` with CSRF token. Route hits `throttle:leads`, then `LeadController::store`. Validation runs. We pull the Property, build the candidate set (listing owner + agents whose `coverage_areas` match the address), insert the Lead with `is_assigned=false`, sync the `lead_candidates` pivot. Mailables dispatch (queued → SMTP), `SendLeadSmsNotification::dispatch` enqueues the Twilio job. Response is JSON for AJAX or a flash + redirect for normal requests.

**Q: How did you handle the case where multiple agents cover the same area?**
A: The lead arrives unassigned; all candidates see it read-only. Only the admin can assign via `/admin/leads/{id}/assign`. The endpoint validates that the chosen agent is actually in the lead's candidate list (auth check + integrity check). Once assigned, `LeadController::updateStatus` aborts 403 for anyone else.

**Q: Why a `lead_candidates` pivot instead of just emailing everyone?**
A: Persistence matters — the admin needs to see *who could have taken this* days later, and we need to enforce read-only visibility on the agent dashboard. A pivot keeps that authoritative; emails are just a side-effect notification.

### Laravel
**Q: What is a query scope?**
A: A reusable, named query fragment defined on the model. `scopeApproved($q) => $q->where('status','approved')` lets you call `Property::approved()->paginate()` and chain it with other scopes. Keeps query logic out of controllers.

**Q: What's the difference between an observer and an event listener?**
A: Observers are Eloquent-specific — they hook into `creating/saving/updated/deleted`. Events are general-purpose — anyone can dispatch and anyone can subscribe. We use both: the Observer reacts to model state changes, and on approval it dispatches the `PropertyApproved` event which other parts of the system (e.g. analytics) can listen to without coupling.

**Q: How does Laravel's queue system work?**
A: Jobs implement `ShouldQueue`. When you `dispatch()` them, they're serialised to a backend (database, Redis, SQS, …). A worker process (`php artisan queue:work`) pulls and executes them. `sync` driver runs inline for dev. Retries with backoff are configurable.

**Q: What is mass-assignment and how do you protect against it?**
A: Mass-assignment is `Model::create($request->all())` — if you don't whitelist columns, an attacker can POST `is_admin=1` and become admin. We use `$fillable = [...]` on every model and deliberately omit privileged fields. Belt-and-braces: `$hidden = ['is_admin']` on User so even leaked JSON doesn't reveal admin state.

**Q: Why use route model binding?**
A: It centralises 404/IDOR logic — `/properties/{slug}` auto-resolves to a Property, and `firstOrFail()` returns 404 if not found. Controllers receive a typed model, not a raw id, so they can't accidentally query the wrong table.

**Q: What's a service provider?**
A: A bootstrap class that wires up bindings into the service container and runs `boot()` logic at app start. `AppServiceProvider::boot()` is where we register `PropertyObserver`. Service providers are also where you'd register policies, view composers, and macro extensions.

**Q: Difference between `$fillable` and `$guarded`?**
A: They're inverses. `$fillable` is a whitelist (only these can be mass-assigned). `$guarded` is a blacklist (everything except these can be mass-assigned). We use `$fillable` because whitelists are safer — adding a new column is opt-in, not accidental.

**Q: How does Eloquent prevent SQL injection?**
A: Every query is built through the query builder which uses PDO prepared statements with parameter binding. Even `whereRaw` accepts a bindings array — we pass user input as the second argument, never via string interpolation.

### Security
**Q: How is XSS prevented in Blade?**
A: `{{ $value }}` runs `htmlspecialchars` — escaping `<`, `>`, `&`, `"`, `'`. To render raw HTML you have to explicitly use `{!! $value !!}`. We never do that for user-supplied content. Plus we `strip_tags()` free-text inputs at the controller layer for defence in depth, and our CSP restricts script sources.

**Q: Walk me through the image-upload security.**
A: Four layers, all server-side: (1) `image` rule — `getimagesize()` must succeed, blocks renamed `.php`. (2) `mimes:jpeg,png,jpg,webp` — extension whitelist. (3) `mimetypes:image/jpeg,…` — actual MIME sniffed from file bytes via fileinfo. (4) `dimensions:min/max` — blocks 1×1 tracking pixels and decompression-bomb images. Plus 5 MB cap. Spatie Media Library re-encodes to standard formats and stores under a hashed path.

**Q: How do you prevent CSRF?**
A: Laravel's `VerifyCsrfToken` middleware is on by default for the web routes. Every form has `@csrf` which injects a hidden `_token` field bound to the session. AJAX requests send `X-CSRF-TOKEN` header (we set it from a `<meta>` tag). API routes (`/api/*`) are stateless so they don't need CSRF — but they require auth tokens instead.

**Q: What's SSRF and how did you defend the panorama proxy?**
A: SSRF = Server-Side Request Forgery — an attacker passes a URL that makes our server fetch internal resources (e.g. `http://169.254.169.254/` AWS metadata). We `parse_url()` the input, require `http(s)` scheme, and resolve the host via `gethostbyname` then test the IP with `FILTER_VALIDATE_IP | FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE` to reject loopback / private / reserved ranges. 25 MB size cap, 30s timeout, and `throttle:60,1` on the route to prevent abuse.

**Q: Why is your CSP using `'unsafe-inline'` for scripts?**
A: Trade-off for development velocity — Blade-generated inline scripts in views need it. To harden, we'd switch to nonce-based CSP: generate a per-request nonce, include it in every `<script nonce="…">`, and update the header to `script-src 'nonce-…' 'self'`. That's a 30-minute change.

**Q: How are passwords stored?**
A: `Hash::make($password)` runs bcrypt with cost 10 (configurable). Verification is `Hash::check($plain, $hashed)` which is constant-time. Passwords are never logged, never returned in API responses (the `$hidden` array excludes them).

**Q: How does the throttle middleware work?**
A: It uses Laravel's `RateLimiter`. `throttle:60,1` = 60 requests per 1 minute per IP. Named limiters (`throttle:login`) use custom logic in `RouteServiceProvider::configureRateLimiting()`. Once exceeded, returns HTTP 429 with `Retry-After` header.

**Q: How do you protect admin endpoints?**
A: Route group with `middleware(['auth','admin'])`. The custom `admin` middleware checks `auth()->check() && auth()->user()->is_admin === true`, else `abort(403)`. Admin is set directly in the DB (never mass-assignable). Every admin action is logged with the admin's user id.

### Real-Estate Domain
**Q: How does the polygon search work?**
A: Frontend sends a list of `{lat,lng}` vertices. Backend computes the bounding box (min/max of each), uses it as a `WHERE BETWEEN` pre-filter that hits the composite `(lat, lng)` index. The candidate set is then filtered in PHP using the ray-casting point-in-polygon algorithm.

**Q: How is the mortgage formula derived?**
A: Standard annuity formula: `M = P * (r(1+r)^n) / ((1+r)^n - 1)` where P = loan, r = monthly rate, n = total months. Zero-interest is a separate branch (`P/n`) to avoid div-by-zero. Balloon support: we use the long-amortization payment but stop at the balloon-term month and report the outstanding balance as the lump sum.

**Q: How does the comparison view work?**
A: Frontend tracks selected IDs in JS, caps at 4. Submit goes to `/compare?ids=1,2,3,4`. Backend loads those properties with amenities, filters to approved only, returns a side-by-side Blade view with all attributes lined up in a table.

### Performance
**Q: How do you scale this?**
A: (1) Caching — listings cached with version invalidation; Redis ready. (2) Queued jobs offload email/SMS. (3) DB indexes on the hot columns (status, price, lat/lng, FULLTEXT). (4) Eager-load relations to kill N+1. (5) Spatie conversions serve right-sized images. (6) Pannellum is self-hosted so no third-party iframe latency. For prod-scale we'd add: a CDN for assets, an external search engine (Algolia/Meilisearch) via Scout, and PostGIS for true spatial indexing instead of Haversine.

**Q: Where might N+1 queries appear?**
A: Listing index loops over properties and renders agent name. We `with(['user','amenities'])` to eager-load. Lead dashboard `with('property')`. Admin lead list `with(['property','user','candidates'])`.

---

## 7. Quick Reference — Numbers to Know

| Metric | Value |
|---|---|
| Laravel version | 12 |
| PHP version | 8.2 |
| Migrations | 22 |
| Models | 11 |
| Unit tests passing | 22 (32 assertions) |
| FULLTEXT index columns | title, description, address |
| Mortgage edge cases tested | 0%, balloon, full down, large price |
| Maximum properties in compare | 4 |
| Image upload max size | 5 MB |
| Image upload allowed types | JPEG, PNG, WEBP |
| Listings cache TTL | 300 s |
| API rate limit (default) | 60 req/min |
| Mortgage rate limit | 30 req/min |
| Twilio retries | 3 with backoff [30, 120, 300] s |
| Lead pipeline stages | new, contacted, viewing, negotiation, closed, lost |
| Property status enum | pending, approved, rejected, sold |

---

## 8. If They Ask "What Would You Do Next?"

1. **Switch to Laravel Scout + Algolia/Meilisearch** for typo-tolerant search and instant indexing.
2. **PostGIS** instead of Haversine for true spatial indexing (orders of magnitude faster at scale).
3. **Filament admin panel** to replace the hand-written admin views.
4. **2FA** for admin accounts (Google Authenticator / TOTP).
5. **API + Sanctum tokens** for a future mobile app.
6. **Nonce-based CSP** removing `'unsafe-inline'`.
7. **Image WebP conversion** in Spatie pipelines for ~30 % size reduction.
8. **Background panorama tiling** (Pannellum supports multi-resolution tiles for huge panoramas).
9. **Lead SLA monitoring** — alert admin if a candidate doesn't act within X hours.

---

## 9. One-Liner Wins (use these in answers)

- "Defence in depth": we don't trust any single layer — validation runs at the request, model, and DB level.
- "Convention over configuration": route model binding, `$fillable`, naming conventions — Laravel does the right thing if you follow the conventions.
- "Pay for what you use": the panorama proxy caches to disk so we never re-fetch; cache invalidation is version-based so we don't enumerate keys.
- "Security is a posture, not a checklist": every layer of the stack (route, middleware, validation, model, DB) has a defence.

Good luck.
