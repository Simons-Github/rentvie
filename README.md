# RentVie

RentVie is a booking-platform concept for furnished WG rooms in Vienna: a public room grid, an authenticated application with private document uploads, and a Filament admin that can accept or decline stays.

RentVie ist ein unabhängiges Portfolio-Projekt, inspiriert von realen Coliving-Buchungsplattformen in Wien. Keine Verbindung zu bestehenden Unternehmen oder Marken.

This is **demo software**. It does not take live bookings or live Stripe charges, and must not be used with real identity documents or live customer data. Stripe, if configured, must stay on **test-mode** keys (`pk_test_` / `sk_test_`).

## Stack

- PHP 8.3, Laravel 12, MySQL 8, Vite
- Laravel Breeze (Blade) for applicant auth
- Livewire 4 + Filament 5 for the public filters/wizard and `/admin`
- Spatie Permission (`admin`, `applicant`)
- Pest 3 against a **MySQL** test database (SQLite is the wrong tool here)
- Laravel Cashier (Stripe Checkout, **test mode only**) for deposit + first month rent
- Cache: Redis for the public room grid (`CACHE_STORE=redis`); `database` still works without Redis
- Queues: Redis + Laravel Horizon (`QUEUE_CONNECTION=redis`); `database` plus `queue:work` still works without Redis

## Setup

```bash
cp .env.example .env
php artisan key:generate
```

Create two MySQL databases (`rentvie` and `rentvie_testing`) and point `.env` at the first. Then:

```bash
composer install
npm install
php artisan migrate:fresh --seed
php artisan storage:link
npm run build
php artisan serve
```

Local mail goes to the `log` driver. With Redis running, set `QUEUE_CONNECTION=redis` and run `php artisan horizon` (or `composer run dev`) so lease PDFs and queued mail leave the request. Without Redis, `QUEUE_CONNECTION=database` and `php artisan queue:work` still work. Tests use `QUEUE_CONNECTION=sync`.

The homepage room grid is cached per filter set. Point `CACHE_STORE` at Redis when it is available (Herd/Docker/`redis-server`). Publishing, unpublishing, or occupying a room bumps the cache version so the next request is fresh. Tests use the in-memory `array` store.

The Horizon dashboard is at `/horizon` and is limited to the `admin` role in every environment, including local.

## Stripe test mode (optional, local)

Use **test keys only**. Never put `pk_live_` / `sk_live_` in `.env`.

1. Copy the commented placeholders from `.env.example` into `.env` and fill them from the [Stripe test dashboard](https://dashboard.stripe.com/test/apikeys).
2. Forward webhooks:

```bash
stripe listen --forward-to localhost:8000/stripe/webhook
```

3. Put the printed `whsec_...` into `STRIPE_WEBHOOK_SECRET` and restart the app.
4. After signing a lease, pay with `4242 4242 4242 4242`. The lease becomes `active` only when `checkout.session.completed` is verified. Cancel or expiry leaves `payment_pending` so the applicant can retry.

Tests mock Stripe and use dummy keys in `phpunit.xml`. They never call the live network.

Follow-up reminders (stale applications after 48h, unsigned leases after 24h) run on the scheduler. Locally use `php artisan schedule:work`, or send a one-off batch with `php artisan follow-ups:send`. In production, cron `* * * * * php artisan schedule:run`.

## Demo accounts — local development only

> **Do not ship these credentials.**  
> `admin@rentvie.test`, `maya@example.com`, `jonas@example.com` and the shared password `password` exist only for **local** `php artisan serve` / `migrate:fresh --seed`.  
> They must **never** be seeded, copied, or left enabled on any publicly reachable preview, staging, or production deployment.

| Role | Email | Access |
| --- | --- | --- |
| Admin | `admin@rentvie.test` | `/admin` |
| Applicant | `maya@example.com` | apply + dashboard |
| Applicant | `jonas@example.com` | apply + dashboard |

Seeded listings are Unsplash placeholders, clearly marked as demo copy.

## Before a production or public demo deploy

1. **Do not run `DemoListingSeeder` in that environment.** Replace it with real inventory, or skip seeding users entirely and create a single operator account out of band.
2. Generate a new `APP_KEY`. Confirm `.env` / host secrets are unique to that environment and are not committed.
3. Set `APP_DEBUG=false`, `APP_ENV=production`, and force HTTPS (`SESSION_SECURE_COOKIE=true` behind TLS).
4. Point mail, queue, and database at non-local services. Keep the `local` disk private; never expose `storage/app/private`.
5. Run `composer audit` and `npm audit`. Wipe any previously seeded PII with a fresh migrate (no demo seeder).

## How double-booking is prevented

Multiple people may apply for the same room. The room is **not** reserved on submit.

Only **Accept** in Filament occupies the room:

1. `AcceptApplicationAction` starts a short DB transaction.
2. It `lockForUpdate()`s the `rooms` row first (deterministic lock order).
3. It creates a lease with status `draft` (PDF generation then moves it to `sent`) and marks the application accepted.
4. Sibling open applications for that room are rejected after the lease exists.
5. Mail is queued with `afterCommit()`, so a rollback cannot notify.

MySQL has no exclusion constraints, so occupancy is also enforced with a generated column `leases.occupies_room` (1 while status is `draft`, `sent`, `signed`, `payment_pending`, or `active`, otherwise NULL) and a unique index on `(room_id, occupies_room)`. A race that slips past the lock still fails with a unique violation, mapped to `RoomAlreadyOccupiedException`.

Tests cover sequential double-accept, the unique constraint, and a two-connection `lockForUpdate` wait. Do not run this domain against SQLite.

## Security notes

- Application files live on the private `local` disk (`storage/app/private`). There is no public URL. Download goes through `application-documents.show` after the policy check.
- Uploads are limited to PDF/JPG/PNG, 5 MB, and at most three files. MIME type is taken from file content, not the extension alone.
- Login, register, apply, withdraw, upload, and community RSVP routes are rate-limited. Security headers (CSP, X-Frame-Options, nosniff) are applied globally.
- PII kept in the demo: name, email, move-in date, motivation, ID and student certificate. Treat it as disposable; wipe with `php artisan migrate:fresh --seed`.

Suggested CI: `php artisan test` against MySQL, plus `composer audit` and `npm audit`.

## Phase 2 (not built)

Blog. E-signature, Stripe test checkout, the house community calendar (`/community`), en/de UI locale switching, automated follow-up emails (`php artisan follow-ups:send`), Redis caching for the public room grid, and Laravel Horizon (`/horizon`, Redis queues) are in place. `rooms.video_tour_url` remains an intentional seam.
