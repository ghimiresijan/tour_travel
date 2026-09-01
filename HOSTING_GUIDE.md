# NepalTravels hosting guide

## Hosting target

NepalTravels is a traditional PHP + MySQL application and can be deployed under `public_html/` on Apache or cPanel shared hosting. Use PHP 8.2 or newer with PDO MySQL and cURL enabled. The included `vendor/` directory contains the eSewa SDK dependency; if Composer is available on the host, `composer install --no-dev --optimize-autoloader` can be run from the project root.

## Upload and configure

Upload the project files into the intended document root. Do not upload a local `.env` file containing development credentials. Copy `.env.example` to `.env` on the server and fill in the database connection, public HTTPS URL, eSewa settings, `APP_ENV=production`, and a long random `SETUP_TOKEN`.

Create a dedicated MySQL/MariaDB database and user in cPanel. Grant that user access only to the NepalTravels database. Set `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, and `DB_PASSWORD` to those values. If the hosting provider supplies `DATABASE_URL`, it can be used instead; the final path segment must contain the database name.

## Initialize the database

From SSH, run:

```bash
php scripts/setup_db.php
```

If SSH is not available, import `database.sql` through phpMyAdmin and then remove or restrict the `scripts/` directory. The root `.htaccess` blocks direct access to setup utilities, tests, Composer metadata, environment files, logs, and vendor files under Apache. If your host does not permit `.htaccess`, apply equivalent deny rules in the hosting control panel or Nginx configuration.

## HTTPS and payment

Set `SITE_URL` to the final HTTPS URL so login redirects, image URLs, and eSewa callbacks are generated correctly. Keep `ESEWA_ENVIRONMENT=test` until approved credentials are available. Production payment verification is **REQUIRES PRODUCTION CONFIGURATION** until a valid eSewa product code, secret key, and gateway transaction have been configured.

## First-login security

Log in with the seeded administrator only during initial setup, change the password immediately, and do not leave the demo credentials active on a public site. Use a non-root database account. Confirm that `.env` is not downloadable, directory indexes are disabled, and the site redirects to HTTPS.

## Common cPanel checks

| Check | Expected result |
|---|---|
| PHP version | 8.2 or newer |
| Extensions | PDO, PDO MySQL, cURL, JSON |
| Document root | Project contents inside `public_html/` or a chosen subdirectory |
| File permissions | Files readable by the web user; no world-writable application files |
| Database | MySQL/MariaDB database initialized from `scripts/setup_db.php` or `database.sql` |
| Public URL | HTTPS URL saved in `SITE_URL` |
| Payment | Test credentials first; production credentials required for live payment |
