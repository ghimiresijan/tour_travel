# NepalTravels

A complete Tour and Travel Booking Management System built with core PHP and MySQL.

## 📂 Project Structure

This project has been restructured for security and production readiness, especially tailored for containerized environments like **Coolify**.

```text
/
├── config/             # Secure configuration files (e.g., config.php)
├── scripts/            # CLI utilities (e.g., setup_db.php)
├── public/             # 🌐 Web Root (Configure your web server to serve this folder)
│   ├── admin/          # Admin dashboard & management
│   ├── auth/           # Login, registration, and logout logic
│   ├── booking/        # Booking processing and status updates
│   ├── payments/       # Payment gateway integrations (WIP)
│   ├── user/           # Customer dashboard and profile
│   ├── assets/         # CSS, JS, and static images
│   ├── index.php       # Homepage
│   └── package.php     # Individual package view
├── .env.example        # Environment variables template
└── README.md           # Project documentation
```

## 🚀 Features
*   **User Authentication**: Secure login and registration with password hashing.
*   **Role-based Access**: Separate dashboards for `user` and `admin`.
*   **Tour Packages**: Browse and view detailed itineraries for Himalayan treks.
*   **Booking System**: Seamlessly book packages with dynamic price calculations.
*   **Admin Management**: Admins can view and change booking statuses.

## 🛠️ Local Development Setup

1. **Clone the repository** and place it in your web server directory (e.g., `htdocs` for XAMPP).
2. **Environment Variables**:
   * Copy `.env.example` to a new file named `.env`.
   * Update your MySQL database credentials inside `.env`.
3. **Database Setup**:
   * Open your terminal, navigate to the project root, and run the setup script:
     ```bash
     php scripts/setup_db.php
     ```
   * *This will automatically connect to your database, build the tables, and insert demo packages and an admin account.*
4. **Serve the App**:
   * Ensure your local web server (Apache/Nginx) sets the **Document Root** to the `public/` directory.

## ☁️ Deployment (Coolify)

This project is optimized for deployment on Coolify using Nixpacks.

1. **Create a PHP Application** in Coolify connected to your Git repository.
2. **Set the Publish Directory**: In the Nixpacks build settings, ensure your publish directory is set to `/public`.
3. **Link Database**: Create a MySQL/MariaDB database in Coolify and click **Link** on your Application settings. Coolify will automatically inject the `DATABASE_URL` environment variable.
4. **Run Database Setup**: 
   * Go to the **Terminal** tab of your deployed application in Coolify.
   * Run `php scripts/setup_db.php` to initialize the production database.
   * *Note: The app will securely connect to the internal Docker database network.*

## 🔐 Demo Credentials
After running the setup script, you can log in with the following demo admin account:
* **Email:** `admin@nepaltravels.com`
* **Password:** `admin123`
