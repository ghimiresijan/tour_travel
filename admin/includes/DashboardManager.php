<?php

class DashboardManager {
    private PDO $pdo;

    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
    }

    public function getDashboardData(): array {
        // Statistics
        $total_bookings  = $this->pdo->query("SELECT COUNT(*) FROM bookings")->fetchColumn();
        $pending         = $this->pdo->query("SELECT COUNT(*) FROM bookings WHERE status='pending'")->fetchColumn();
        $confirmed       = $this->pdo->query("SELECT COUNT(*) FROM bookings WHERE status='confirmed'")->fetchColumn();
        $cancelled       = $this->pdo->query("SELECT COUNT(*) FROM bookings WHERE status='cancelled'")->fetchColumn();
        $total_customers = $this->pdo->query("SELECT COUNT(*) FROM users WHERE role='user'")->fetchColumn();
        $total_revenue   = $this->pdo->query("SELECT COALESCE(SUM(total_price),0) FROM bookings WHERE payment_status='paid'")->fetchColumn();
        $pending_revenue = $this->pdo->query("SELECT COALESCE(SUM(total_price),0) FROM bookings WHERE status='confirmed' AND payment_status='pending'")->fetchColumn();

        // Today's Snapshot
        $today_bookings  = $this->pdo->query("SELECT COUNT(*) FROM bookings WHERE DATE(created_at)=CURDATE()")->fetchColumn();
        $today_revenue   = $this->pdo->query("SELECT COALESCE(SUM(total_price),0) FROM bookings WHERE DATE(created_at)=CURDATE() AND payment_status='paid'")->fetchColumn();
        $new_users_today = $this->pdo->query("SELECT COUNT(*) FROM users WHERE DATE(created_at)=CURDATE() AND role='user'")->fetchColumn();

        // Recent Bookings (last 10)
        $recent_bookings = $this->pdo->query("
            SELECT b.*, u.name AS user_name, u.email, p.name AS package_name
            FROM bookings b
            JOIN users u ON b.user_id = u.id
            JOIN packages p ON b.package_id = p.id
            ORDER BY b.created_at DESC LIMIT 10
        ")->fetchAll();

        // Recent Users (last 6)
        $recent_users = $this->pdo->query("
            SELECT *, (SELECT COUNT(*) FROM bookings WHERE user_id=users.id) AS bookings
            FROM users WHERE role='user' ORDER BY created_at DESC LIMIT 6
        ")->fetchAll();

        // Monthly Bookings (last 6 months)
        $monthly = $this->pdo->query("
            SELECT DATE_FORMAT(created_at, '%b %Y') AS month,
                   MONTH(created_at) AS m, YEAR(created_at) AS y,
                   COUNT(*) AS cnt,
                   COALESCE(SUM(CASE WHEN payment_status='paid' THEN total_price ELSE 0 END),0) AS revenue
            FROM bookings
            WHERE created_at >= DATE_SUB(NOW(), INTERVAL 6 MONTH)
            GROUP BY YEAR(created_at), MONTH(created_at), DATE_FORMAT(created_at, '%b %Y')
            ORDER BY y ASC, m ASC
        ")->fetchAll();

        // Top Packages
        $top_packages = $this->pdo->query("
            SELECT p.name, COUNT(b.id) AS cnt,
                   COALESCE(SUM(CASE WHEN b.payment_status='paid' THEN b.total_price ELSE 0 END),0) AS revenue
            FROM packages p
            LEFT JOIN bookings b ON b.package_id = p.id
            GROUP BY p.id, p.name ORDER BY cnt DESC LIMIT 6
        ")->fetchAll();
        $max_pkg_cnt = !empty($top_packages) ? max(array_column($top_packages, 'cnt')) : 1;

        return [
            'total_bookings' => $total_bookings,
            'pending' => $pending,
            'confirmed' => $confirmed,
            'cancelled' => $cancelled,
            'total_customers' => $total_customers,
            'total_revenue' => $total_revenue,
            'pending_revenue' => $pending_revenue,
            'today_bookings' => $today_bookings,
            'today_revenue' => $today_revenue,
            'new_users_today' => $new_users_today,
            'recent_bookings' => $recent_bookings,
            'recent_users' => $recent_users,
            'monthly' => $monthly,
            'top_packages' => $top_packages,
            'max_pkg_cnt' => $max_pkg_cnt
        ];
    }
}
