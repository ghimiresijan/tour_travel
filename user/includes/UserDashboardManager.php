<?php

class UserDashboardManager {
    private PDO $pdo;

    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
    }

    public function getDashboardData(int $user_id): array {
        $data = [];

        // User's bookings
        $stmt = $this->pdo->prepare("
            SELECT b.*, p.name AS package_name, p.duration_days, p.price AS pkg_price,
                   p.difficulty, p.image_url, p.location,
                   COALESCE(b.payment_status, 'pending') AS payment_status
            FROM bookings b
            JOIN packages p ON b.package_id = p.id
            WHERE b.user_id = ?
            ORDER BY b.created_at DESC
        ");
        $stmt->execute([$user_id]);
        $bookings = $stmt->fetchAll();
        $data['bookings'] = $bookings;

        $data['total_bookings'] = count($bookings);
        $data['confirmed']      = count(array_filter($bookings, fn($b) => $b['status'] === 'confirmed'));
        $data['pending']        = count(array_filter($bookings, fn($b) => $b['status'] === 'pending'));
        $data['total_spent']    = array_sum(array_column(
            array_filter($bookings, fn($b) => $b['payment_status'] === 'paid'), 'total_price'
        ));

        // Extra stat computations
        $confirmed_bookings = array_filter($bookings, fn($b) => $b['status'] === 'confirmed');
        $data['days_adventured'] = array_sum(array_column($confirmed_bookings, 'duration_days'));
        $data['avg_trip_cost']   = $data['confirmed'] > 0 ? ($data['total_spent'] / max($data['confirmed'], 1)) : 0;

        // Unique locations visited (confirmed bookings)
        $data['locations_visited'] = count(array_unique(array_filter(
            array_column(array_values($confirmed_bookings), 'location')
        )));

        // Travel Tier
        if ($data['confirmed'] >= 10)       { $tier = 'Legend';      $tier_icon = '🏆'; $tier_color = '#f59e0b'; $tier_next = null;  $tier_progress = 100; }
        elseif ($data['confirmed'] >= 5)    { $tier = 'Adventurer';  $tier_icon = '⛰️'; $tier_color = '#6366f1'; $tier_next = 10;   $tier_progress = round(($data['confirmed'] / 10) * 100); }
        elseif ($data['confirmed'] >= 1)    { $tier = 'Explorer';    $tier_icon = '🧭'; $tier_color = '#10b981'; $tier_next = 5;    $tier_progress = round(($data['confirmed'] / 5) * 100); }
        else                                { $tier = 'Newcomer';    $tier_icon = '🌱'; $tier_color = '#3b82f6'; $tier_next = 1;    $tier_progress = 0; }

        $data['tier']          = $tier;
        $data['tier_icon']     = $tier_icon;
        $data['tier_color']    = $tier_color;
        $data['tier_next']     = $tier_next;
        $data['tier_progress'] = $tier_progress;

        // Upcoming trip (next future, non-cancelled)
        $us = $this->pdo->prepare("
            SELECT b.*, p.name AS package_name, p.image_url, p.location, p.duration_days,
                   COALESCE(b.payment_status,'pending') AS payment_status
            FROM bookings b
            JOIN packages p ON b.package_id = p.id
            WHERE b.user_id = ? AND b.travel_date >= CURDATE() AND b.status != 'cancelled'
            ORDER BY b.travel_date ASC LIMIT 1
        ");
        $us->execute([$user_id]);
        $data['upcoming'] = $us->fetch();

        // Recommended packages
        $data['packages'] = $this->pdo->query("SELECT * FROM packages ORDER BY created_at DESC LIMIT 6")->fetchAll();

        // Account wishlist. Older installations may not have the table until
        // scripts/setup_db.php is run, so keep the dashboard usable meanwhile.
        $data['wishlist'] = [];
        try {
            $ws = $this->pdo->prepare("\n                SELECT p.id, p.name, p.price, p.image_url, p.location, p.duration_days, p.difficulty\n                FROM wishlists w\n                JOIN packages p ON p.id = w.package_id\n                WHERE w.user_id = ?\n                ORDER BY w.created_at DESC\n                LIMIT 6\n            ");
            $ws->execute([$user_id]);
            $data['wishlist'] = $ws->fetchAll();
        } catch (PDOException $e) {
            error_log('Wishlist fetch skipped: ' . $e->getMessage());
        }

        return $data;
    }
}
