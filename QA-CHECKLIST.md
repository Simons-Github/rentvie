# Manual browser QA

Use a real browser at **375px**, **768px**, and **1280px**. Seeded login: `maya@example.com` / `password` (applicant) and `admin@rentvie.test` / `password` (admin). Local only.

## 1. Homepage `/`

- [ ] The first screen is the **room grid**, not a services landing page.
- [ ] Hero, USP row, filters, cards, testimonials, and FAQ are all present.
- [ ] Each card shows **all-inclusive** rent, room type, and a registration badge when relevant.
- [ ] At **375px**: “Filter rooms” is a collapsed accordion; the grid is one column; header links wrap instead of overflowing.
- [ ] At **768px**: two-column grid; filters are visible without the accordion.
- [ ] At **1280px**: three-column grid; pine/brick/limestone palette, **no blue or purple**.
- [ ] Empty filter result (e.g. max €1) shows the dashed empty state, not a blank page.
- [ ] Pagination previous/next stays usable if more than nine rooms exist.
- [ ] Switching **de** / **en** in the header keeps that language on the next page. After login, follow-up mail uses the same language.

## 2. Room detail `/rooms/{slug}`

- [ ] Unique `<title>` and meta description; cover image is used for Open Graph when present.
- [ ] All-inclusive price, deposit, badges, description, amenities, video tour (YouTube/Vimeo embed when a URL is set, otherwise the coming-soon panel), OSM map.
- [ ] Unpublished or occupied rooms are not reachable from the grid; occupied rooms show a reserved note instead of Apply.
- [ ] “Apply to move in” is full-width and tappable at 375px.

## 3. Guest apply redirect

- [ ] Logged-out visit to `/rooms/{slug}/apply` redirects to `/login`.
- [ ] After login as Maya, you land back on the apply wizard (or can reach it in one click), not a dead end.

## 4. Applicant wizard and dashboard

- [ ] Wizard steps: stay → documents → review. **Back** from step 3 still shows the uploaded file names; you do not have to re-select PDFs/JPGs.
- [ ] Invalid files (`.txt`, over 5 MB) show an error and do not advance.
- [ ] Submit flashes a confirmation and lists the application on `/dashboard` with stepper **Application sent**.
- [ ] Document download links work for **your** files and 403 for another account (Jonas).
- [ ] Withdraw only appears on open applications and returns you to the dashboard with status Withdrawn.

## 5. Filament `/admin`

- [ ] Maya cannot open `/admin` (403). Guest is sent to `/admin/login`.
- [ ] Admin login uses pine/brick, not Filament default blue/violet.
- [ ] Open two applications on one room (Maya + Jonas). **Accept** one: a lease `draft` is created and then becomes `sent` with a PDF; the other application is declined; the room drops off `/`.
- [ ] Accepting the second application shows an occupied error; there is still **one** lease.
- [ ] Decline with a reason stores the reason and emails stay queued (check `storage/logs/laravel.log` if mail is `log`).
- [ ] Opening a submitted application moves it to **In review**.

## 6. Cross-checks

- [ ] No unescaped user motivation HTML on dashboard or admin view.
- [ ] Security headers present (`X-Frame-Options`, `nosniff`) on `/`.
- [ ] After accept, a new load of `/` no longer lists that room (the grid cache is invalidated; a hard refresh is enough).

## 7. Lease signature and Stripe test payment

- [ ] Maya’s dashboard shows **Contract** / **Please sign** with the PDF iframe after accept.
- [ ] Signing with a mismatched name is rejected; signing with the account name moves the lease to `signed` and shows **Payment**.
- [ ] Without Stripe test keys, **Pay deposit and first month** fails instead of opening a local fake checkout. Configure `STRIPE_KEY` / `STRIPE_SECRET` (test mode) for this step.
- [ ] With test keys, the same button redirects to Stripe Checkout. Card `4242 4242 4242 4242`.
- [ ] `stripe listen --forward-to localhost:8000/stripe/webhook` is running; after success the lease is `active` and the stepper shows payment complete / move-in confirmed.
- [ ] Cancel or expire checkout: status stays `payment_pending`; **Retry payment** still works.
- [ ] Jonas cannot open Maya’s checkout (403). Admin Filament lease table shows Payment pending / Paid badges.

## 8. Follow-up emails

- [ ] With `QUEUE_CONNECTION=sync` (or a running `php artisan horizon` / `queue:work`), backdate an open application’s `created_at` by 49 hours and run `php artisan follow-ups:send`. `storage/logs/laravel.log` contains the review reminder; `review_reminder_sent_at` is set.
- [ ] Switch the UI to **de**, submit or use a German applicant, and confirm the reminder subject/body is German even if `APP_LOCALE=en`.
- [ ] A second run does not send another copy of that reminder.
- [ ] A sent, unsigned lease with `updated_at` 25 hours back gets a signature reminder. A signed lease does not.

## 9. Community calendar `/community`

- [ ] Header and footer expose **Community**. Homepage teaser links to the calendar.
- [ ] At **375px**: event rows stack (date, copy, RSVP); header links wrap.
- [ ] Published upcoming events appear; unpublished drafts do not; a past event can sit in the history list.
- [ ] Guest sees **Log in to RSVP**. After login as Maya, **I am in** stores an RSVP and **Cancel RSVP** removes it.
- [ ] A **Residents only** event shows the gate for Maya until her lease is **signed**; Jonas cannot cancel Maya’s RSVP.
- [ ] Admin Filament **Community → Community events** can create/edit a published event; Maya cannot open `/admin/community-events`.

## 10. Horizon `/horizon`

- [ ] Guest and Maya (applicant) get 403 at `/horizon`. Admin (`admin@rentvie.test`) can open the dashboard.
- [ ] With Redis running, `QUEUE_CONNECTION=redis` and `php artisan horizon`, accept an application: the PDF job shows in Horizon and the lease becomes `sent`.
- [ ] Without Redis, `QUEUE_CONNECTION=database` plus `php artisan queue:work` still processes mail and PDFs; Horizon itself will not start. Redis remains optional for the room grid (`CACHE_STORE=redis`).

## 11. Public demo guards

- [ ] A pine demo banner is visible on home, login, dashboard, and `/admin/login`: not a real rental, no real IDs or live cards.
- [ ] Footer links **Imprint** and **Privacy**. Those pages say the site is a portfolio project.
- [ ] Response includes `X-Robots-Tag: noindex, nofollow`. `/robots.txt` disallows `/`.
- [ ] `/register` is available **locally**. On a production-like deploy it is 404 and the header has no “Get started”.
- [ ] Login shows the applicant demo email. Admin password is not printed.
- [ ] Stripe live keys (`pk_live_` / `sk_live_`) must not be in `.env`; the app should refuse to start checkout with them.
- [ ] The apply wizard does not show file inputs; submit still attaches the bundled sample PDFs.
