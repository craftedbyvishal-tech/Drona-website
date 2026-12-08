# Sample content — replace before launch

The wireframe left many items as `[TBC]`. To make the site testable end to end,
each one is filled with a believable **sample** value. Everything below is made
up and must be swapped for the real thing (most live in `_src/data.py`, the page
fragments in `_src/pages/`, or `_src/partials/footer.html`). Rebuild with
`python _src/build.py` after editing.

## Site-wide
| Item | Sample used | Where |
|---|---|---|
| WhatsApp number | +91 98765 43210 (links still show a "Number TBC" toast; set `WHATSAPP_NUMBER` in `js/home.js`) | footer, contact |
| Email | hello@drona.example, privacy@drona.example | footer, contact, privacy |
| Address | 2nd Floor, 14 Hauz Khas Village, New Delhi 110016 | footer, contact, privacy |
| Instagram | @drona.coaching (link shows a toast) | footer, contact, gallery |
| Company name | Drona Sports Coaching Pvt. Ltd. | footer, legal |
| Reply time / hours | "within a few hours", Mon–Sat 9 AM–8 PM IST | contact |

## Camps
| Item | Sample used |
|---|---|
| Goa prices | Shared ₹ 90,000 (from client, Home doc) · Ensuite ₹ 1,05,000 (sample) (incl. GST) |
| Gudauri dates | Mon 8 – Fri 19 Feb 2027 |
| Gudauri prices | SKIO shared ₹ 1,24,000 / solo ₹ 1,48,000 · Marco Polo shared ₹ 1,59,000 / solo ₹ 1,89,000 |
| Places left | Goa 8 of 12, Gudauri 11 of 16 (the handover says never show this unless live) |
| Goa surf house | "Casa Ondas", Ashwem |
| Apnea | AIDA certificate, 3 m pool in Calangute; Varghese "AIDA instructor, 5-minute static PB" |
| Assistant coaches | Rohit and Sana |
| Goa days 2–10, Gudauri days 2–12 | Drafted from the at-a-glance plans (real copy: handover tabs 03 and 04) |
| Camp FAQ answers beyond the first | Drafted from facts on each page |

## Coaches (`_src/data.py`)
Everything beyond the one-line records in the wireframe is sample: years coaching,
certifications (e.g. Appu "ISA Level 2"), "in their words" quotes, story paragraphs,
"what you'll work on" lists, the record tables, and Appu's Academy founding year.

## Coach-run camps
Both camps are samples for testing the template: **Point Break Week** (Appu) and
**Kazbegi Freeride Days** (Toma), with made-up dates, prices, plans and inclusions.

## About
Devanshi's "where it clicked" moment (Mulki, with Appu) and the founder photo.

## Journal
Authors, dates and read times on every post, and the full text of every post
**except** "Why a one-hour lesson won't teach you to surf" (wireframe copy).

## FAQ
Answers that weren't on the homepage are drafts (cancellation tiers, date moves,
insurance "required", group dates for 6+, visa guidance).

## Legal (privacy, terms, refunds, waiver)
All section text is a development draft. The refund tiers (90/50/25/0%) and
retention periods are invented. A lawyer's wording replaces all of it.

## Checkout
Payment is simulated (no gateway). GST shown as 5% of the inclusive price.
Test promo code: `FIRSTWAVE` (10% off).

## Photos
All imagery is Unsplash stand-ins (see `assets/img/home/CREDITS.md`). The gallery
and coach photos must be real DRONA footage and the real coaches before launch.
