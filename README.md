# NepalTravels

A PHP and MySQL tour booking app for browsing packages, creating bookings, and managing reservations as an admin.

## Project Layout

```text
/
├── config/          # Database/bootstrap configuration
├── public/          # Browser-facing app entrypoint
│   ├── admin/
│   ├── assets/
│   ├── auth/
│   ├── booking/
│   ├── user/
│   ├── index.php
│   ├── package.php
│   └── packages.php
├── scripts/         # CLI helpers such as DB setup and password hashing
├── .env.example
├── composer.json
└── README.md
```

## Features

The app includes user registration and login, package browsing, booking creation, and admin-side booking management.

## Run with XAMPP

1. Copy the project folder into `xampp/htdocs`, for example `C:\xampp\htdocs\tour_travel`.
2. Start Apache and MySQL from the XAMPP Control Panel.
3. Create a database named `nepaltravels` in phpMyAdmin.
4. Copy `.env.example` to `.env` if you want to override the defaults. XAMPP-local defaults are already:
   ```env
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=nepaltravels
   DB_USERNAME=root
   DB_PASSWORD=
   ```
5. Open a terminal in the project root and run:
   ```bash
   php scripts/setup_db.php
   ```
6. Visit `http://localhost/tour_travel/public/` in your browser.

If you want the cleaner Apache URL `http://localhost/`, configure a virtual host or change the Apache document root to the project’s `public/` folder.

## Run Locally Without XAMPP

If you already have PHP installed, you can use the built-in server instead:

```bash
php -S 127.0.0.1:8000 -t public
```

Then open `http://127.0.0.1:8000`.

## Deploy on Coolify

1. Create a PHP app in Coolify from this repository.
2. Set the app to serve `public/` when Coolify asks for a web root or publish directory.
3. Link or create a MySQL/MariaDB database so Coolify injects `DATABASE_URL` or the equivalent `DB_*` environment values.
4. Run `php scripts/setup_db.php` from the Coolify terminal after the database is available.

If Coolify is configured to serve the repository root, the app will not have a web index there, so the correct fix is still to point the web root at `public/`.

## Demo Credentials

After running the setup script, use these seeded accounts:

- Admin: `admin@nepal.com` / `admin123`
- User: `user@nepal.com` / `user123`
