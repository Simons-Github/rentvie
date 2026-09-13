# RentVie

RentVie is a booking-platform concept for furnished rooms in shared apartments in Vienna: a public room grid, an authenticated application with private document uploads, and a Filament admin that can accept or decline stays.

RentVie ist ein unabhängiges Portfolio-Projekt, inspiriert von realen WG-Buchungsplattformen in Wien. Keine Verbindung zu bestehenden Unternehmen oder Marken.

This is **demo software**. It does not take live bookings or live Stripe charges, and must not be used with real identity documents or live customer data. Stripe, if configured, must stay on **test-mode** keys (`pk_test_` / `sk_test_`).

## Stack

- PHP 8.3, Laravel 12, MySQL 8, Vite
- Laravel Breeze (Blade) for applicant auth
- Livewire 4 + Filament 5 for the public filters/wizard and `/admin`
- Spatie Permission (`admin`, `applicant`)
- Pest 3 against a **MySQL** test database (SQLite is the wrong tool here)
- Laravel Cashier (Stripe Checkout, **test mode only**) for deposit + first month rent. Stripe Connect is out of scope for the demo.
- Cache: Redis for the public room grid (`CACHE_STORE=redis`); `database` still works without Redis
- Queues: Redis + Laravel Horizon (`QUEUE_CONNECTION=redis`); `database` plus `queue:work` still works without Redis
- Optional: Sentry (`SENTRY_LARAVEL_DSN`) and private S3 (`FILESYSTEM_DISK=s3`) for a public deploy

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

Listing copy lives in `DemoListingSeeder`. After pulling copy changes, run `php artisan db:seed --class=DemoListingSeeder` (or `migrate:fresh --seed`) so room descriptions update in the local database.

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

Checkout charges RentVie’s Stripe account (test mode). Marketplace payouts via Stripe Connect were in the original spec and are intentionally not built.

Follow-up reminders (stale applications after 48h, unsigned leases after 24h) run on the scheduler. Locally use `php artisan schedule:work`, or send a one-off batch with `php artisan follow-ups:send`. In production, cron `* * * * * php artisan schedule:run`. Switching the UI to German stores `users.locale`, so those mails go out in German even when the scheduler process is on `APP_LOCALE=en`.

## Optional S3 (private files)

`FILESYSTEM_DISK=local` stores application documents and lease PDFs on `storage/app/private`. For a public deploy, set `FILESYSTEM_DISK=s3` and fill the `AWS_*` keys. Objects are private; downloads still go through `application-documents.show` and `leases.contract` after the policy check. Room photos stay on the `public` disk or as Unsplash URLs.

## Optional Sentry

Leave `SENTRY_LARAVEL_DSN` empty locally and in tests. In production, paste a project DSN from [Sentry](https://sentry.io/). Default PII is off (`SENTRY_SEND_DEFAULT_PII=false`).

## Demo accounts — local development only

> **Do not ship these credentials.**  
> `admin@rentvie.test`, `maya@example.com`, `jonas@example.com` and the shared password `password` exist only for **local** `php artisan serve` / `migrate:fresh --seed`.  
> `DatabaseSeeder` calls `DemoListingSeeder` only in `local` and `testing`. In any other environment the demo seeder throws instead of creating those accounts.

| Role | Email | Access |
| --- | --- | --- |
| Admin | `admin@rentvie.test` | `/admin` |
| Applicant | `maya@example.com` | apply + dashboard |
| Applicant | `jonas@example.com` | apply + dashboard |

Seeded listings are Unsplash placeholders, clearly marked as demo copy.

## Before a production or public demo deploy

This is a **recruiter demo**, not a live rental product. The app already closes registration, attaches sample PDFs instead of identity uploads, refuses Stripe live keys, noindexes the site, and refuses to boot with `APP_DEBUG=true` or a publicly served private disk.

1. **Do not run `DemoListingSeeder` in that environment.** `php artisan db:seed` already skips listings and community events outside `local`/`testing`. Seed a public demo with `php artisan db:seed --class=ShowcaseSeeder` after setting `SHOWCASE_ADMIN_EMAIL`, a strong `SHOWCASE_ADMIN_PASSWORD` (not `password`, at least 12 characters), and `SHOWCASE_APPLICANT_PASSWORD`. Point `RENTVIE_DEMO_APPLICANT_PASSWORD` at the same applicant password so the login page can show it.
2. Generate a new `APP_KEY`. Confirm `.env` / host secrets are unique to that environment and are not committed.
3. Set `APP_DEBUG=false`, `APP_ENV=production`, `FORCE_HTTPS=true`, and `SESSION_SECURE_COOKIE=true` behind TLS. Match `APP_URL` to the public hostname (including `https://`).
4. Point mail, queue, and database at non-local services. Keep `MAIL_MAILER=log` unless you really want reset mail to leave the server. Keep private files off a public disk: `FILESYSTEM_DISK=local` must stay at `storage/app/private` with `FILESYSTEM_DISK_SERVE=false`, or use `FILESYSTEM_DISK=s3` with a private bucket. Never expose application documents or lease PDFs.
5. Set `SENTRY_LARAVEL_DSN` if you want error reports. Keep `SENTRY_SEND_DEFAULT_PII=false`.
6. Run `composer audit` and `npm audit`. Wipe any previously seeded PII with a fresh migrate (no local demo seeder).
7. Keep Stripe on **test-mode** keys. The app refuses to boot or start checkout if `STRIPE_KEY` / `STRIPE_SECRET` look like live keys.
8. Registration is closed in production. The apply wizard attaches sample PDFs instead of accepting identity uploads (`RENTVIE_SAMPLE_DOCUMENTS_ONLY=false` is ignored there). `robots.txt` and `X-Robots-Tag` default to noindex.
9. Put your real name and a real contact address in `RENTVIE_OPERATOR_NAME` and `RENTVIE_OPERATOR_EMAIL` so `/imprint` and `/privacy` are not `@rentvie.test`.
10. Run a queue worker (`php artisan horizon` or `queue:work`) and cron `* * * * * php artisan schedule:run`. Shared Maya/Jonas accounts collect leftover applications — reset periodically with `php artisan migrate:fresh` then `ShowcaseSeeder` again.

What you still have to provision yourself (hosting, DNS, secrets) is listed at the end of this README under **Public demo — operator setup**.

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

- Application files live on the private default disk (`local`, or `s3` when `FILESYSTEM_DISK=s3`). There is no public URL. Download goes through `application-documents.show` after the policy check. The local disk is not HTTP-served (`FILESYSTEM_DISK_SERVE=false`).
- Uploads are limited to PDF/JPG/PNG, 5 MB, and at most three files. MIME type is taken from file content, not the extension or the client-supplied Content-Type. Outside local/testing the wizard attaches bundled sample PDFs instead and rejects identity file bindings; a `RENTVIE_SAMPLE_DOCUMENTS_ONLY=false` override is ignored there.
- Login, register, apply, withdraw, upload, and community RSVP routes are rate-limited. Security headers (CSP, X-Frame-Options, nosniff, noindex) are applied globally. `/register` is 404 outside local and testing.
- Registration marks the email verified immediately so the **local** demo funnel is usable with the `log` mail driver. `User` does not implement `MustVerifyEmail`, so the `verified` middleware is not an access-control boundary. Do not treat that as production email proof.
- PII kept in the local demo: name, email, move-in date, motivation, ID and student certificate. Treat it as disposable; wipe with `php artisan migrate:fresh --seed`. Accounts with applications or leases cannot be deleted from the profile screen. Imprint and privacy pages are at `/imprint` and `/privacy`.

CI runs on GitHub Actions: Pint, Vite build, Pest against MySQL, `composer audit`, and `npm audit` (advisory, non-blocking).

## Phase 2

E-signature, Stripe test checkout, the house community calendar (`/community`), en/de UI locale switching (persisted on the user for follow-up mail), YouTube/Vimeo room tours, automated follow-up emails (`php artisan follow-ups:send`), Redis caching for the public room grid, Laravel Horizon (`/horizon`, Redis queues), optional Sentry, and optional private S3 are in place. Stripe Connect is out of scope; Checkout is the demo payment path. A public blog is not on this branch.

## Phase 3 (not in scope)

A live Vienna rental product is a different project. Deferred on purpose:

- Austrian tenancy contracts, qualified e-signature, Impressum as a real company, AGB/KSchG
- Live Stripe keys, Connect/payouts, refunds, invoices
- Real email verification, GDPR export/erasure (including document purge), retention schedules
- Admin lease end / room turnover, 2FA, PHPStan, automated deploy
- German transactional mail for accept/reject/paid (only follow-up reminders are translated today)

## Public demo — operator setup

The application code cannot create a host, domain, TLS certificate, or Stripe account. After the repo is deployed, you still need:

1. **Host** with PHP 8.3, MySQL 8, Composer, Node 22 (build assets on CI or on the server), and Redis if you want Horizon plus the room-grid cache. Laravel Forge, Ploi, or a small VPS all work. There is no Docker/Forge recipe in this repo.
2. **Domain + TLS.** Point DNS at the host. Terminate HTTPS. Set `APP_URL` to that `https://` origin, `FORCE_HTTPS=true`, and `SESSION_SECURE_COOKIE=true`.
3. **Secrets on the host only** (copy the commented block at the bottom of `.env.example`). Generate `APP_KEY` on the server. Use a strong `SHOWCASE_ADMIN_PASSWORD`. Never commit `.env`.
4. **Build and migrate** on the host:

```bash
composer install --no-dev --optimize-autoloader
npm ci && npm run build
php artisan key:generate --force
php artisan migrate --force
php artisan db:seed --class=ShowcaseSeeder
php artisan storage:link
php artisan config:cache && php artisan route:cache && php artisan view:cache
```

5. **Process manager:** a queue worker (`php artisan horizon` with Redis, or `php artisan queue:work`) and cron `* * * * * php artisan schedule:run`. Restart workers after each deploy.
6. **Stripe test mode (optional).** Create a Stripe test account, paste `pk_test_` / `sk_test_` / `whsec_` into the host env, and add the endpoint `https://your-host/stripe/webhook` in the Stripe test dashboard. Card `4242 4242 4242 4242`.
7. **Sentry (optional).** Create a Laravel project, paste the DSN, keep `SENTRY_SEND_DEFAULT_PII=false`.
8. **Imprint contact.** Set `RENTVIE_OPERATOR_NAME` and `RENTVIE_OPERATOR_EMAIL` to values you actually read. `/imprint` is a portfolio disclaimer, not a company filing.
9. **Smoke test** after DNS works: `/` shows the demo banner and rooms; `/register` is 404; `/login` shows the Maya credentials you configured; apply skips file inputs; `/admin` does not accept `password`; `X-Robots-Tag` is `noindex, nofollow`.
10. **Periodic reset.** Maya and Jonas are shared accounts. When the funnel is cluttered, run `php artisan migrate:fresh` then `ShowcaseSeeder` again.

Do not put live Stripe keys, real passports, or `APP_DEBUG=true` on that host. Live Stripe keys and debug mode refuse to boot.
