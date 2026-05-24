# Agent User Guide

## Becoming an agent

1. Register a buyer account.
2. Visit **/become-agent** and submit:
   - Agency name, license number, phone
   - Coverage areas (one or more cities you serve)
3. An admin reviews and approves. You get an email once approved.

## Posting a listing

1. **Dashboard → My Listings → Create**.
2. Fill in: title, description, price, bedrooms/bathrooms, area, address.
3. Drop a pin on the map (latitude/longitude auto-fills).
4. Optional: virtual-tour URL (e.g. Matterport), floor-plan URL.
5. Upload images — JPEG/PNG/WebP, ≤ 5 MB each. Spatie Media Library generates
   `thumb`, `card`, and `large` conversions.
6. Submit. The listing enters **pending** state and is queued for admin
   approval. You'll receive an email on approval or rejection (with notes).

## Lead management (CRM)

- **Dashboard → Leads** lists every lead on your properties.
- Pipeline stages: `new → contacted → viewing → negotiation → closed / lost`.
- Drag-and-drop or update via the pipeline view.
- Each lead has a follow-up **Tasks** tab — due dates feed the calendar at
  **/tasks-calendar**.
- Closing a lead increments your `total_sales` and `total_revenue`
  performance metrics (visible on **Dashboard → Performance**).

## Multi-agent area routing

When a buyer inquires on your listing, the lead is primarily assigned to
**you** (the listing owner). Up to 3 backup agents — chosen from those whose
`coverage_areas` include the listing's city, ranked by conversion rate and
total sales minus active load — get a courtesy notification so you have
cover if you're offline.

## Notifications

- **Email** notifications are sent via the queue (`php artisan queue:work`).
- **SMS** notifications use Twilio. Set `TWILIO_*` env vars and
  `TWILIO_ENABLED=true` to enable; without those, SMS is logged but not sent.

## Visits

- **Dashboard → Visits** shows buyer-scheduled visits.
- Approve / decline / mark completed from the row actions.

## Performance dashboard

- Total sales, total revenue, conversion rate, active listings.
- Revenue pipeline: sum of `offered_price` on non-lost leads × 3% commission.
