# NepalTravels image fixes

The package image system now uses deterministic name-based mapping for the four seeded itineraries:

| Package name | Canonical asset |
| --- | --- |
| Everest Base Camp | `assets/img/packages/everest-base-camp.webp` |
| Pokhara & Annapurna | `assets/img/packages/pokhara-annapurna.jpg` |
| Chitwan Jungle Safari | `assets/img/packages/chitwan-jungle-safari.jpg` |
| Lumbini Pilgrimage | `assets/img/packages/lumbini-pilgrimage.jpg` |

The shared `getPackageImageUrl()` resolver in `config/config.php` replaces legacy seed URLs, missing local files, and the old randomizer filenames only for known package names. Valid custom admin-uploaded images remain unchanged.

The random `fix_images.php` script was replaced with a deterministic repair script. The homepage, package list, package detail, booking summary, user dashboard, admin booking view, admin edit preview, and legacy homepage destination cards now use the shared resolver. The package-list placeholder title `TEST123` was also replaced with `NepalTravels — Trek Packages`.

The final archive intentionally excludes the private `.env` file. Copy `.env.example` to `.env` and set the database credentials before running the project.

## Site-wide review additions

The shared stylesheets now use the supplied NepalTravels palette consistently: saffron `#f4a45a`, ink `#1a1814`, black `#0d0d0d`, cream surface `#f7f6f3`, muted text `#6b6760`, and the red, amber, and green difficulty/status backgrounds.

Authentication pages, package listing, trek detail, booking, dashboard, payment, and result views were checked for layout consistency. The legacy global payment `body` rules were scoped with `checkout-page`, `failure-page`, and `success-page` body classes so they no longer distort login, registration, or dashboard layouts.

The login view include was corrected for Linux case sensitivity (`Login_view.php`). The updated public routes returned HTTP 200 in a local PHP/MariaDB smoke test, all PHP files passed syntax checks, and the booking validation suite passed valid minimum/maximum travelers, invalid traveler counts, today/past dates, and malformed dates. The successful booking smoke-test row was removed after verification; no payment was submitted.
