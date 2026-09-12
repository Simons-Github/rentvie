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

## 2. Room detail `/rooms/{slug}`

- [ ] Unique `<title>` and meta description; cover image is used for Open Graph when present.
- [ ] All-inclusive price, deposit, badges, description, amenities, video placeholder, OSM map.
- [ ] Unpublished or occupied rooms are not reachable from the grid; occupied rooms show a reserved note instead of Apply.
- [ ] “Apply for this room” is full-width and tappable at 375px.

## 3. Guest apply redirect

- [ ] Logged-out visit to `/rooms/{slug}/apply` redirects to `/login`.
- [ ] After login as Maya, you land back on the apply wizard (or can reach it in one click), not a dead end.

## 4. Applicant wizard and dashboard

- [ ] Wizard steps: stay → documents → review. **Back** from step 3 still shows the uploaded file names; you do not have to re-select PDFs/JPGs.
- [ ] Invalid files (`.txt`, over 5 MB) show an error and do not advance.
- [ ] Submit flashes a confirmation and lists the application on `/dashboard` with stepper **Request sent**.
- [ ] Document download links work for **your** files and 403 for another account (Jonas).
- [ ] Withdraw only appears on open applications and returns you to the dashboard with status Withdrawn.

## 5. Filament `/admin`

- [ ] Maya cannot open `/admin` (403). Guest is sent to `/admin/login`.
- [ ] Admin login uses pine/brick, not Filament default blue/violet.
- [ ] Open two applications on one room (Maya + Jonas). **Accept** one: a lease `pending_signature` appears, the other application is declined, the room drops off `/`.
- [ ] Accepting the second application shows an occupied error; there is still **one** lease.
- [ ] Decline with a reason stores the reason and emails stay queued (check `storage/logs/laravel.log` if mail is `log`).
- [ ] Opening a submitted application moves it to **In review**.

## 6. Cross-checks

- [ ] No unescaped user motivation HTML on dashboard or admin view.
- [ ] Security headers present (`X-Frame-Options`, `nosniff`) on `/`.
- [ ] After accept, the public grid no longer lists that room without a refresh workaround (hard refresh is fine).

## 7. Community calendar `/community`

- [ ] Header and footer expose **Community**. Homepage teaser links to the calendar.
- [ ] At **375px**: event rows stack (date, copy, RSVP); header links wrap.
- [ ] Published upcoming events appear; unpublished drafts do not; a past event can sit in the history list.
- [ ] Guest sees **Log in to RSVP**. After login as Maya, **I am in** stores an RSVP and **Cancel RSVP** removes it.
- [ ] A **Residents only** event shows the gate for Maya until her lease is **signed**; Jonas cannot cancel Maya’s RSVP.
- [ ] Admin Filament **Community → Community events** can create/edit a published event; Maya cannot open `/admin/community-events`.
