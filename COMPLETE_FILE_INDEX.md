# NepalTravels complete file index

This archive is the complete **PHP + HTML + CSS + MySQL** application. Extract the entire archive into `C:\xampp\htdocs\nepaltravels_tour\`; do not copy individual files selectively. The project contains all application code, local package imagery, the bundled eSewa SDK, database setup, and deployment documentation.

## Required runtime files

| Location | Purpose | Required |
|---|---|---|
| `index.php` | Public homepage and package highlights | Yes |
| `config/` | Database connection, environment loading, sessions, CSRF, image URL helpers, and access guards | Yes |
| `includes/` | Shared application helpers and compatibility code | Yes |
| `auth/` | User login, registration, logout, and authentication views | Yes |
| `booking/` | Booking creation, payment entry, callbacks, and booking actions | Yes |
| `packages/` | Package listing and detail pages | Yes |
| `user/` | Traveler dashboard, bookings, saved routes, and wishlist endpoint | Yes |
| `admin/` | Administrator login, dashboard, packages, bookings, users, payments, reports, and settings | Yes |
| `views/` | Shared legacy-compatible view files | Yes |
| `assets/css/` | Main, public, admin, and dashboard stylesheets | Yes |
| `assets/js/` | Public interaction scripts | Yes |
| `assets/img/packages/` | Everest, Annapurna, Chitwan, and Lumbini package images | Yes |
| `vendor/` | Composer dependencies, including `remotemerge/esewa-php-sdk` | Yes for eSewa |
| `composer.json` and `composer.lock` | Dependency manifest and locked versions | Yes |
| `composer.phar` | Optional local Composer executable included for convenience | Optional |

## Database and configuration files

| File | Use |
|---|---|
| `database.sql` | Import into phpMyAdmin for the base schema, including users, packages, bookings, and account-backed wishlists |
| `scripts/setup_db.php` | Preferred initializer and migration helper; also normalizes legacy package image paths |
| `.env.example` | Safe configuration template; copy it to a root `.env` and fill in local values |
| `.htaccess` | Apache protection for environment files, metadata, and non-public directories |

The actual `.env` file is intentionally excluded from this archive. Create it locally with database values, `SITE_URL=http://localhost/nepaltravels_tour`, `ESEWA_ENVIRONMENT=test`, `ESEWA_PRODUCT_CODE=EPAYTEST`, and your private non-empty `ESEWA_SECRET_KEY`.

## Feature and repair documentation

`contact.php` is the public trip-planning enquiry form, and `admin/messages.php` is the protected admin inbox for reading and closing enquiries. `README.md` gives the general project setup. `HOSTING_GUIDE.md` explains cPanel and Apache hosting. `DEPLOYMENT_CHECKLIST.md` gives the production sequence. `ESEWA_XAMPP_SETUP.md` explains the empty-secret fix and test mode. `ESEWA_OFFICIAL_TEST_CHECKOUT.md` explains the official hosted eSewa UAT login flow, test credentials, and production safety rules. `IMAGE_FIX_XAMPP.md` documents the Windows image-path repair. `FINAL_HANDOFF_REPORT.md` records the verified feature set. `FINAL_SETTINGS_HOME_FIX.md` records the settings CSS and homepage image repair. `FINAL_VERIFICATION_REPORT.md` contains the earlier verification matrix. `READY_TO_USE_REPORT.md` describes the original readiness work.

## Main URLs after XAMPP installation

| Page | URL |
|---|---|
| Homepage | `http://localhost/nepaltravels_tour/index.php` |
| Packages | `http://localhost/nepaltravels_tour/packages/trek_list.php` |
| User login | `http://localhost/nepaltravels_tour/auth/login.php` |
| User dashboard | `http://localhost/nepaltravels_tour/user/dashboard.php` |
| Admin login | `http://localhost/nepaltravels_tour/admin/login.php` |
| Admin dashboard | `http://localhost/nepaltravels_tour/admin/admin_dashboard.php` |
| Admin settings | `http://localhost/nepaltravels_tour/admin/settings.php` |

## Safe exclusions

The archive excludes the real `.env`, private credentials, temporary databases, server logs, and local verification-only files that are not needed by the application runtime. The included `.env.example` is a template only and contains no private secret.

## Installation order

Start Apache and MySQL in XAMPP. Create a MySQL database, then import `database.sql` or run `scripts/setup_db.php`. Copy `.env.example` to `.env` in the project root and update the database credentials. Open the homepage. For payment testing, set a real eSewa test secret and restart Apache. Change any seeded administrator password before public hosting.
