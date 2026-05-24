# Admin User Guide

## Becoming an admin

Admin status is set directly in the database (deliberately not mass-assignable):

```bash
php artisan tinker
>>> $u = App\Models\User::where('email','a.said@tapi.co')->first();
>>> $u->is_admin = true;
>>> $u->save();
```

Or, when seeding, set `is_admin = true` in `DatabaseSeeder`.

## Property approval workflow

- **/admin/properties/pending** lists pending submissions.
- For each property:
  - **Approve** — sets `status = approved`, `approved_at = now`. Triggers:
    - Owner notification email (queued)
    - Property search-index update
    - `PropertyApproved` event broadcast
  - **Reject** — requires a `rejection_notes` field (1–1000 chars).
    Triggers rejection email with the notes embedded.
- **Bulk approve** — pick multiple, approve in one POST.

## Agent application review

- **/admin/users** shows users with a pending `agent_application`.
- Approve sets the `agents` row and grants agent privileges; reject just
  clears the application.

## Review moderation

- **/admin/reviews** — approve / reject buyer reviews before they go live on
  the listing.

## Property reports

- **/admin/reports** — buyer-submitted reports. Update status to `reviewed` /
  `actioned` / `dismissed`. Use these to remove fraudulent listings.

## User management

- Toggle active / inactive.
- Promote to admin or agent.
- Inactive users can't log in.

## Analytics

- **/admin** shows totals: users, properties (by status), leads (by stage),
  visits, revenue pipeline.

## Operational notes

- Caches: property listings are cached 5 minutes; the observer invalidates on
  every save / delete and on status changes.
- Queue: run `php artisan queue:work` (or `queue:listen` in dev) to process
  mail + SMS.
- Sitemap: `/sitemap.xml` is rebuilt on every request from approved listings.
