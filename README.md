# 🏔️ NepalTravels — Tour & Travel Booking Platform

NepalTravels is a premium, lightweight, and modern tour and travel booking platform tailored for trekking, safari, and pilgrimage packages in Nepal. Built with a clean architecture (Vanilla PHP & CSS), it includes an intuitive user interface, interactive package discovery, a secure booking system, and a powerful admin management dashboard.

---

## 🚀 Key Features

### 👤 User Interface & Experience
- **Dynamic Landing Page**: Modern, responsive homepage showcasing featured packages, user testimonials, search filters, and statistics.
- **Trek Discovery**: Explore detailed lists of treks and search by keyword, difficulty level, and duration.
- **Detailed Trek Pages**: In-depth information for each destination including description, duration, pricing, maximum altitude, difficulty, location, and a visual gallery.
- **Interactive Bookings**: Easy-to-use checkout form allowing users to select travel dates, input travelers, and add custom notes.
- **User Dashboard**: Track booking statuses (`pending`, `confirmed`, `cancelled`) and payment history.

### 🛡️ Admin & Control Panel
- **Dashboard Metrics**: Real-time snapshot of bookings, user growth, pending/paid revenue, and recent system actions.
- **Analytics Charts**: Dynamic analytics reports visualizing monthly sales trends and tour popularity using Chart.js.
- **Package Management**: CRUD operations for adding, editing, and deleting trekking packages.
- **Booking Moderation**: Review bookings, update status, and manage payment statuses (`pending`, `paid`, `failed`).
- **User Moderation**: View all registered users and block/unblock accounts to ensure security.

---

## 🛠️ Technology Stack
- **Backend**: PHP 8.x (Vanilla, OOP PDO Database Access)
- **Database**: MySQL / MariaDB (SQL Strict Mode & `ONLY_FULL_GROUP_BY` compliant)
- **Frontend**: HTML5, Vanilla CSS3 (Custom responsive styling, modern layouts, glassmorphism), CSS animations, Tabler Icons, Font Awesome.
- **Charts & Visualizations**: Chart.js (v4.4.0)

---

## 📁 Directory Structure

The project has been refactored to eliminate complex URL rewrites or internal redirects, running cleanly from the root directory:

```text
tour_travel/
├── admin/                  # Admin Panel Files
│   ├── css/                # Admin-specific CSS
│   ├── partials/           # Admin layout partials (sidebar, header)
│   ├── admin_dashboard.php # Admin dashboard snapshot
│   ├── packages.php        # Manage packages (CRUD)
│   ├── bookings.php        # Manage bookings
│   ├── reports.php         # Analytics & charts
│   └── users.php           # User management
├── assets/                 # Shared Assets
│   ├── css/                # Main frontend & custom stylesheets
│   ├── js/                 # Shared JavaScript scripts
│   └── images/             # Tour images & static assets
├── auth/                   # Authentication System
│   ├── login.php           # User/Admin Login
│   ├── register.php        # User Registration
│   └── logout.php          # Session termination
├── booking/                # Booking Process
│   ├── checkout.php        # Booking creation and checkout
│   └── confirmation.php    # Post-booking confirmation screen
├── config/                 # Platform Configuration
│   └── config.php          # Database setup and connection wrapper
├── packages/               # Trekking & Tour Modules
│   ├── trek_list.php       # Package discovery page
│   └── trek_detail.php     # Package details page
├── scripts/                # Utility & Database Setup scripts
│   └── setup_db.php        # DB migration & seeding script
├── user/                   # User Workspace
│   └── dashboard.php       # User bookings and profile management
├── .env.example            # Environment variables template
├── index.php               # Front-facing landing page (entrypoint)
└── README.md               # Project documentation
```

---

## ⚙️ Installation & Local Setup

### 1. Prerequisites
- **Web Server**: Apache, Nginx, or PHP Built-in Server.
- **PHP**: Version 8.0 or higher.
- **Database**: MySQL 5.7+ or MariaDB 10.3+.

### 2. Clone the Repository
```bash
git clone https://github.com/ghimiresijan/tour_travel.git
cd tour_travel
```

### 3. Configure Environment Variables
Copy `.env.example` to `.env` and fill in your database credentials:
```bash
cp .env.example .env
```
Open `.env` and configure:
```env
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=nepaltravels
DB_USERNAME=root
DB_PASSWORD=your_secure_password
```

### 4. Initialize Database & Seed Sample Data
Execute the database setup script via CLI or access it in your browser:
```bash
php scripts/setup_db.php
```
*Alternatively, visit `http://localhost/scripts/setup_db.php` in your browser.*

This script automatically:
1. Creates the database (if it doesn't exist).
2. Generates the necessary tables (`users`, `packages`, `bookings`).
3. Seeds default user credentials:
   - **Admin Account**: `admin@nepal.com` / `admin123`
   - **Demo User Account**: `user@nepal.com` / `user123`
4. Seeds 4 standard adventure packages (Annapurna, Everest, Chitwan, Lumbini).

---

## 🗄️ Database Schema

The database uses three main tables with relational constraints:

```mermaid
erDiagram
    users ||--o{ bookings : "places"
    packages ||--o{ bookings : "belongs to"

    users {
        int id PK
        string name
        string email UK
        string phone
        string password
        enum role "('user', 'admin')"
        tinyint is_blocked
        timestamp created_at
    }

    packages {
        int id PK
        string name
        text description
        string location
        int duration_days
        decimal price
        enum difficulty "('easy', 'moderate', 'hard')"
        int max_altitude
        string image_url
        timestamp created_at
    }

    bookings {
        int id PK
        int user_id FK
        int package_id FK
        int travelers
        date travel_date
        decimal total_price
        enum status "('pending', 'confirmed', 'cancelled')"
        enum payment_status "('pending', 'paid', 'failed')"
        text notes
        timestamp created_at
        timestamp updated_at
    }
```

---

## 🚢 Production Deployment

The project is pre-configured to be zero-config deployable with modern deployment engines (e.g., **Coolify** or **Nixpacks**).

If your environment injects a `DATABASE_URL` environment variable, the config wrapper in `config/config.php` will automatically parse it and prioritize it over the standard `.env` variables:
```php
$env_url = getenv('DATABASE_URL');
if ($env_url) {
    $parsed = parse_url($env_url);
    // Automatically extracts host, port, username, password, and database path
}
```

---

## 📄 License
This project is open-source and available under the [MIT License](LICENSE).


## Ready-to-use deployment checklist

The application is intended for **PHP 8.2+**, MySQL or MariaDB, PDO MySQL, and the PHP cURL extension. Composer dependencies are already included in this archive; when deploying from source, run `composer install --no-dev --optimize-autoloader` instead of relying on the included `composer.phar`.

### Local setup

1. Copy the environment template and replace all placeholders:

   ```bash
   cp .env.example .env
   ```

2. Set `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`, and `SITE_URL`. For hosted environments that provide a connection string, `DATABASE_URL` may be used; its final path segment is treated as the database name.

3. Initialize the schema and demo records from the command line:

   ```bash
   php scripts/setup_db.php
   ```

   The public Apache configuration denies direct access to setup utilities, so production initialization should be run from the command line. If a controlled internal browser setup is required, temporarily allow the scripts path and configure a `SETUP_TOKEN` of at least 16 characters; never leave that route exposed publicly.

4. Start locally with the PHP development server:

   ```bash
   php -S 127.0.0.1:8000 -t .
   ```

   The PHP development server is for local testing only. Use Apache or Nginx with PHP-FPM for production.

### Production checklist

Use a dedicated database user with only the privileges required by this application. Set `APP_ENV=production`, use a real HTTPS `SITE_URL`, keep `ESEWA_ENVIRONMENT=test` until the eSewa account is approved for production, and provide the production `ESEWA_PRODUCT_CODE` and `ESEWA_SECRET_KEY` through hosting environment variables. Never commit `.env` or real payment credentials.

The root `.htaccess` disables directory listings and denies access to environment files, Composer metadata, logs, tests, setup utilities, and the vendor directory when Apache rewrite support is enabled. Confirm that the hosting provider permits `.htaccess` overrides, or apply equivalent Nginx rules.

After the first successful initialization, change the seeded administrator password immediately. The demo accounts are present only to support local demonstration and should not remain unchanged on a public deployment. Remove or restrict access to `scripts/setup_db.php` after initialization.

### Included verification checks

The project includes the following checks:

```bash
python3 tests/audit_include_paths.py
php tests/booking_validation_smoke.php
```

A final deployment should also be checked manually using the guest, user, and admin journeys described in the supplied project specification. Payment verification requires valid eSewa credentials and cannot be confirmed without a real test or production gateway transaction.

### Important production dependencies

| Area | Required before production use |
|---|---|
| Database | MySQL/MariaDB database, credentials, and schema initialization |
| Web server | Apache with `.htaccess` support or equivalent Nginx configuration |
| Application URL | Public HTTPS URL entered as `SITE_URL` |
| Payments | Valid eSewa environment, product code, and secret key |
| Email | Configure a mail service if transactional email is added by the hosting environment |
| Security | Replace demo credentials and use a dedicated non-root database account |


## Additional hosting files

For shared hosting and cPanel deployments, use `HOSTING_GUIDE.md` for the full upload and configuration process, `DEPLOYMENT_CHECKLIST.md` for the acceptance checks, and `database.sql` when phpMyAdmin import is more convenient than running `scripts/setup_db.php`. These files reflect the actual PHP pages and database structure in this project.
