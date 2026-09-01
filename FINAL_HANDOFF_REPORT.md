# NepalTravels final handoff report

## Project format

NepalTravels remains a traditional **PHP + HTML + CSS + MySQL** application suitable for XAMPP, Apache, cPanel, and standard PHP hosting. No React, Tailwind, or frontend framework was introduced.

## Improvements completed

The final quality pass corrected the Windows XAMPP path normalization in `config/config.php`, so a project installed at `C:\xampp\htdocs\nepaltravels_tour` can generate valid `/nepaltravels_tour/assets/...` image URLs. Homepage, package-list, dashboard, and admin package views now have image fallbacks. The admin package table now shows a real thumbnail instead of a mountain placeholder.

The admin settings view now uses a responsive `.settings-grid`: two aligned cards on desktop, one stacked column below 900px, and full-width mobile actions below 640px. This replaces the fragile inline layout and keeps the form readable on narrow screens.

The public homepage now exposes a clearly labeled Admin Portal for signed-out staff, administrators see a direct Dashboard link after authentication, and administrator users see an Admin shortcut from the traveler dashboard. All of these entry points continue through the existing `requireAdmin()` authorization guard.

The dashboard now stores saved routes in a `wishlists` table tied to each signed-in account, with CSRF-protected add/remove actions and server-rendered saved-route cards. This replaces browser-only localStorage, so a traveler keeps the same shortlist across visits and devices. The dashboard copy now uses an honest route-planning note instead of an unsupported discount promotion, and administrators see a clearly labeled Admin shortcut while role protection remains enforced.

The eSewa payment page now validates `ESEWA_SECRET_KEY` and `ESEWA_PRODUCT_CODE` before calling the SDK. When the secret is empty, it shows a safe setup page instead of the fatal `Secret key cannot be empty` exception. Live gateway access still requires a real eSewa test or production secret; the project never invents payment credentials.

The homepage no longer relies on unsupported ratings or customer-count claims. Policy pages, hosting guidance, deployment checklists, SQL import schema, image repair instructions, and eSewa XAMPP instructions are included.

## Verified results

| Check | Result |
|---|---|
| PHP syntax lint for all application PHP files | PASS |
| Temporary MariaDB schema initialization | PASS |
| Homepage route | HTTP 200 |
| Package listing route | HTTP 200 |
| Terms page | HTTP 200 |
| Privacy page | HTTP 200 |
| Everest package image | HTTP 200 |
| Annapurna package image | HTTP 200 |
| Chitwan package image | HTTP 200 |
| Lumbini package image | HTTP 200 |
| Unauthenticated admin settings protection | HTTP 302 |
| Server smoke-test log | No PHP fatal, warning, or parse errors |
| eSewa empty-secret preflight | Safe setup response implemented |
| Account-backed wishlist table and actions | Implemented with CSRF protection |
| Admin shortcut for authenticated administrators | Implemented with existing role guard |
| ZIP archive integrity | PASS |
| Secret file in final ZIP | Not included |

## XAMPP installation

Extract the ZIP completely into `C:\xampp\htdocs\nepaltravels_tour`. Do not copy only PHP files; the `assets\img\packages\` directory is required. Create the project environment file with `SITE_URL=http://localhost/nepaltravels_tour`, `ESEWA_ENVIRONMENT=test`, `ESEWA_PRODUCT_CODE=EPAYTEST`, and a real non-empty `ESEWA_SECRET_KEY` from the eSewa test account. Restart Apache and hard-refresh the browser with `Ctrl + F5`.

Use the homepage at `http://localhost/nepaltravels_tour/index.php`, settings at `http://localhost/nepaltravels_tour/admin/settings.php`, packages at `http://localhost/nepaltravels_tour/packages/trek_list.php`, and payment at `http://localhost/nepaltravels_tour/booking/pay.php?booking_id=7` after signing in.

## Important production note

The application is ready for local and standard PHP hosting, but live payments cannot be verified without valid eSewa credentials, an approved merchant account, HTTPS callback URLs, and a real gateway transaction. Change the seeded administrator password immediately after installation and do not upload real secrets to source control.
