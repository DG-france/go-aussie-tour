# Needs your input before launch

## Facts copied from the source that look wrong or inconsistent
- **Review figures:** the source says 4.9 with "182+ verified reviews" in one place and "207+" in another, and shows a different review count on every tour. None are shown. Enter the real Google rating and review link in Admin > Site settings to switch the badge on.
- **"People Booked This Month" counters and "125+ Booked":** left out. They do not look like real figures.
- **Home page statistics (214 locations, 149 private tours, 12 advisors):** replaced by live database counts (tour packages, destinations, travel consultants). "7 days support" is kept.
- **Terms and Conditions** open with "Welcome to **Go New Zealand Tours**" (copied as published).
- **Heading "Why Choose Go Australia Tours?"** was written as "Go Aussie Tours".
- **Nights do not match the day plan** on: New Zealand & Kangaroo Island Coastal Discovery; Southern Treasures: New Zealand & Victoria; New Zealand North Island & Victoria Coastal Explorer; Southern Splendour: New Zealand & Victoria; Discover Tasmania & Flinders Island. Fix in Admin > Packages.
- **Classic North Island Explorer 1 and 2:** the source shows "10" under Duration, has no subtitle and lists only 2 days of the day plan. The 6 nights come from their "Package Includes" list. Confirm the length and add the missing days.
- **Two very low prices:** $459 (Tropical North Queensland Coastal & Rainforest Journey) and $395 (Great Ocean Road to Barossa Valley).
- **Currency** is not stated on the source; prices are stored as USD.
- **Two tours with the same name:** "Best of the Northern Territory" (one Chauffeur Driven, one Coach Tours).
- **Photos:** three New Zealand tours have no photos on the source; they borrow the New Zealand destination photo.
- **Partner network:** the source says both "9+ global partners" and "6 leading travel brands"; only the logos and the first sentence are shown.

## Claims to confirm
- **"Stress-Free Payments"** section describes an online system where each traveller pays individually, with instant confirmation. This website takes no payments.
- "Australia's Premier Tour Operator", "7-Day Customer Support", "24-Hour Response", "Dedicated Australian specialists".
- **Testimonials** (Admin > Testimonials) are imported **switched off**. Switch on only real, current reviews from real customers.
- **FAQ answers** about visas (ETA), COVID-19, deposits and payment methods.

## Business details
- Legal company name (Admin > Site settings; it appears in the consent text).
- Address (Mullingar, Ireland), phone +1 978-951-2191, marketing@goaussietours.com, operating hours.
- Facebook and Instagram addresses (the source links are empty).
- Which team members are current.
- Which tours belong to which travel style (the source's themed pages all list the same chauffeur tours).
- Destination pages have photos and tour lists but no written description: add one in Admin > Destinations.

## Legal review
- Terms, Privacy and the consent wording. The Terms say Australian law governs, while the company address is in Ireland.
- The source's own form consent wording differs from the platform's fixed text, which is what the new site shows and stores.

## Keys and accounts (enter in the admin, never in code)
- reCAPTCHA v2 keys for the new domain (Admin > reCAPTCHA); Google's public test keys are in use locally.
- GoHighLevel location and token; Google Sheet and its Apps Script; GTM container and Google Ads conversion; notification email.
- A mail service for lock-out alerts and staff notifications.

## Going live
- Domain and hosting; `.deploy.env` (see DEPLOYMENT.md); a Git repository for this project.
- Change the local admin password; set up two-factor sign-in under My security.
- Run a Lighthouse audit on the hosted or proxied copy (SEO_CHECKLIST.md).

## Now shown on the site, copied from goaussietours.com (2026-12-14): please confirm or remove

- **Reviews** (7 general and 24 on the themed pages): confirm each is from a real customer. Hide any in Admin > Testimonials.
- **"4.9 Excellent Rated, 207+ verified reviews"**: check against your real Google profile (the source also says 182+). Admin > Site settings.
- **"N People Booked This Month", "N+ Booked", "N Customer Reviews"** on tours: fixed numbers typed into the source site, not live data. Admin > Packages (blank hides).
- **214 AU locations, 149 private tours, 12 personal advisors**: fixed figures in the "Next Adventure" band.
- **Online group payments** section: confirm the service exists.

Not copied: the source's old home page (`/home/`), WordPress leftovers (`/test/`, menu fragments, author page), and the Tongariro text on the Adam Smith team page, which describes a different company.

