# NepalTravels deployment checklist

## Before upload

Confirm the host provides PHP 8.2+, PDO MySQL, cURL, HTTPS, and an Apache-compatible document root. Create the production database and a dedicated database user. Copy `.env.example` to `.env`, replace every placeholder, set `APP_ENV=production`, and set the final HTTPS `SITE_URL`.

## After upload

Import `database.sql` through phpMyAdmin or run `php scripts/setup_db.php` over SSH. Confirm that the homepage, package listing, package details, registration, login, user dashboard, admin dashboard, booking form, and logout route load without PHP errors. Change the seeded administrator password immediately.

## Security checks

Verify that `.env`, Composer files, logs, test files, setup utilities, and vendor files are not publicly downloadable. Verify that directory indexing is disabled, HTTPS is active, and the database account is not root. Keep payment secrets outside source control.

## Payment checks

Use eSewa test mode first. Verify amount, booking identifier, transaction identifier, success handling, failure handling, duplicate-payment protection, and database status updates with valid gateway credentials. Live payment testing is **REQUIRES PRODUCTION CONFIGURATION** until production eSewa credentials and a real gateway transaction are available.

## Acceptance matrix

| Area | Status | Evidence |
|---|---|---|
| PHP/HTML/CSS architecture | [IMPLEMENTED] | Existing PHP pages, views, CSS, and MySQL setup retained |
| Authentication and registration | [IMPLEMENTED] | `auth/`, `config/config.php`, CSRF-protected forms |
| Packages and details | [IMPLEMENTED] | `packages/trek_list.php`, `packages/trek_detail.php` |
| Booking and price calculation | [IMPLEMENTED] | `booking/booking.php`, `tests/booking_validation_smoke.php` |
| Admin management | [IMPLEMENTED] | `admin/` pages and `requireAdmin()` guard |
| eSewa integration | [PARTIALLY IMPLEMENTED] | `booking/pay.php`, success and failure callbacks |
| Live eSewa payment | [REQUIRES PRODUCTION CONFIGURATION] | Requires valid credentials and gateway transaction |
| Wishlist/reviews/notifications/destinations/contact/FAQ | [NOT IMPLEMENTED] | No corresponding project modules were found; no fake functionality added |
| Hosting preparation | [IMPLEMENTED] | `.env.example`, `.htaccess`, `HOSTING_GUIDE.md`, `DEPLOYMENT_CHECKLIST.md`, `database.sql` |
