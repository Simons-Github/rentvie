# RentVie design system

Photo-first marketplace for furnished rooms in Vienna. Visual language follows Airbnb listing patterns (white canvas, large rounded photos, sticky booking card) and Booking.com utility (search/filters, price, availability, trust). Properties carry the page; chrome stays quiet.

Do not use cream/limestone full-page backgrounds, serif headlines, terracotta hover-everywhere, or Booking-blue clones.

## Mode

- Public catalog and listing: **Persuade** through photos, then convert with Apply.
- Auth, dashboard, profile: **Operate** — same tokens, denser, no marketing hero.

## Color

| Token | Hex | Role |
|---|---|---|
| background | `#FFFFFF` | Page canvas |
| foreground / ink | `#222222` | Body text |
| muted | `#F7F7F7` | Subtle fills |
| muted-foreground | `#717171` | Secondary text |
| border | `#DDDDDD` | Hairlines |
| primary / pine | `#1F3D2B` | Brand, CTAs, focus |
| pine-dark | `#15281C` | CTA pressed/hover |
| brick | `#9C3B32` | Errors and destructive only |
| on-primary | `#FFFFFF` | Text on pine |

Pine contrast on white exceeds 4.5:1. Do not use brick as a default link hover.

## Typography

- Family: Plus Jakarta Sans (400/500/600/700)
- Body 16px / 1.5, measure ~65ch
- Headings: semibold, tracking -0.02em, `text-wrap: balance`
- Prices: `tabular-nums`
- No all-caps buttons, no serif UI, no eyebrow/kicker labels

## Layout

- Max width `max-w-6xl` (1152px), page padding 16px
- Photo radius 12px (`rounded-xl`); inputs 8px; CTAs pill
- Sticky header `h-16`; listing booking card sticky under it (`top-24`)
- Mobile listing CTA bar fixed to bottom, 44px targets, safe-area padding
- Motion 150–200ms opacity/shadow only; no image scale; honor `prefers-reduced-motion`

## Components

- Room card: photo-dominant 4:3, overlay type badge, title + district + price
- Filters: sticky Booking-style bar
- Listing: mosaic gallery + Alpine lightbox, sticky price card
- Header: white, wordmark, hamburger on small screens

## Copy

Promise: **Your first home in Vienna — furnished, official, ready in days.**

RentVie is rent + Vie(nna) / vie (life). Speak to the person arriving, not to the system.

### Hierarchy

1. Outcome (first home, ready in days)
2. Proofs (all-inclusive rent, no guarantor, registration confirmation)
3. Belonging (people who just arrived too)
4. Legal once (footer, last FAQ)

### Voice

- Second person, active, short sentences
- Specific: district, light, desk, U-Bahn — not stunning / perfect / fully furnished
- Proofs over superlatives
- English never uses “WG”. German keeps WG. Shared housing EN = shared apartment. Inclusive rent DE = Inklusivmiete. Registration EN = registration confirmation (Meldezettel). Wi-Fi DE = WLAN. Neighbourhood heading DE = Die Lage.

### CTA verbs

- Discover: Find a room / Zimmer finden
- Convert: Apply to move in / Jetzt bewerben
- Join: Get started / Registrieren
- Sign: Sign contract / Vertrag unterschreiben
- Pay: Pay deposit and first month / Jetzt zahlen

German CTAs are verb-first and grammatical: never “einziehen bewerben”, never coined labels like “Hausleben” or “Loslegen”.

### Do not

- “product”, “listings”, or “portfolio rebuild” in consumer sentences
- Feature commas in the H1
- Repeat “demo” outside the footer and the last FAQ
- Lead community with barbecue/poker; lead with arriving to people, not an empty week
