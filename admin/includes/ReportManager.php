<?php

class ReportManager {
    private PDO $pdo;

    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
    }

    public function getReportData(): array {
        // Statistics
        $total_bookings = $this->pdo->query("SELECT COUNT(*) FROM bookings")->fetchColumn();
        $total_revenue  = $this->pdo->query("SELECT COALESCE(SUM(total_price),0) FROM bookings WHERE payment_status='paid'")->fetchColumn();
        $pending_revenue = $this->pdo->query("SELECT COALESCE(SUM(total_price),0) FROM bookings WHERE status='confirmed' AND payment_status='pending'")->fetchColumn();
        $total_travelers = $this->pdo->query("SELECT COALESCE(SUM(travelers),0) FROM bookings WHERE status='confirmed'")->fetchColumn();

        // Monthly Revenue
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

        // Package Popularity
        $packages = $this->pdo->query("
            SELECT p.name, COUNT(b.id) AS booking_count, 
                   COALESCE(SUM(b.travelers), 0) AS total_travelers,
                   COALESCE(SUM(CASE WHEN b.payment_status='paid' THEN b.total_price ELSE 0 END), 0) AS total_revenue
            FROM packages p
            LEFT JOIN bookings b ON b.package_id = p.id
            GROUP BY p.id, p.name ORDER BY booking_count DESC
        ")->fetchAll();

        return compact('total_bookings', 'total_revenue', 'pending_revenue', 'total_travelers', 'monthly', 'packages');
    }
}
