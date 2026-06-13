NepalTravels - Project layout

This repository has been reorganized for production-ready structure and future development.

Layout (root):

- public/ -> web document root (pages: index.php, login.php, register.php, package.php, booking.php, admin_dashboard.php, dashboard.php, logout.php, style.css, script.js)
- app/
  - includes/ -> configuration and shared bootstrap (`config.php` live file)
  - booking/ -> booking-related actions (e.g. `update_booking.php`)
  - tools/ -> misc tools (e.g. `hash.php`)
  - packages/ -> moved package backup
  - tests/ -> local/dev tests
- config.php -> small compatibility loader that requires `app/includes/config.php`

Next steps

- Set your webserver DocumentRoot to the `public/` folder (e.g., Apache `DocumentRoot D:/tour_travel/public`).
- Review `app/includes/config.php` for production DB credentials and secrets; do not commit secrets.
- Update any absolute includes/URLs if you later change file locations.
- Optional: implement a front controller (index.php) and move page routing into `app/` controllers for cleaner MVC.

Notes

- A compatibility stub remains at the repository root (`config.php`) so existing relative `require_once 'config.php'` calls continue to work.
- I did not change application logic; only relocated files and added the structure.

If you want, I can now update include paths and routing to use `app/` folders and a single front controller.

Coolify deployment

Two clean deployment options (no Docker required):

- Option A — Use the included `Procfile` (recommended, simplest):
  - The repo now has a `Procfile` with: `web: php -S 0.0.0.0:$PORT -t public`.
  - In Coolify select Nixpacks (auto-detect) or the Procfile option — Nixpacks will respect the `Procfile` and start the built-in PHP server.
  - Add environment variables in Coolify: `DB_HOST`, `DB_PORT`, `DB_NAME`, `DB_USER`, `DB_PASS`, and optionally `APP_ENV`.
  - Enable auto-deploy on push so Coolify redeploys each push.

- Option B — Use the `Dockerfile` (already present) if you prefer a container build (not required).

Notes

- `app/includes/config.php` now reads DB credentials from environment variables (see above env var names). This is safer and works for both Coolify options.
- `public/config.php` forwards to the project-level `config.php` so public files work when the web root is `public/`.

If you want, I can:

- generate a `coolify-variables.md` with recommended variable names and example non-sensitive values, or
- add a `.env.example` to show the expected environment variables.
