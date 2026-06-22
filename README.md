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
