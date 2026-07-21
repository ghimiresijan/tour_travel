<?php

class BookingManager {
    private PDO $pdo;

    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
    }

    public function handlePost(array $post): void {
        if (isset($post['action']) && $post['action'] === 'update_status') {
            $this->updateStatus($post);
        } elseif (isset($post['action']) && $post['action'] === 'update_payment') {
            $this->updatePayment($post);
        }
    }

    private function updateStatus(array $post): void {
        $booking_id = (int)($post['booking_id'] ?? 0);
        $status     = $post['status'] ?? '';
        $allowed    = ['pending', 'confirmed', 'cancelled'];
        
        if ($booking_id && in_array($status, $allowed)) {
            $stmt = $this->pdo->prepare("UPDATE bookings SET status = ? WHERE id = ?");
            $stmt->execute([$status, $booking_id]);
            $_SESSION['flash_success'] = "Booking #{$booking_id} status updated to " . ucfirst($status) . ".";
        } else {
            $_SESSION['flash_error'] = "Invalid status update request.";
        }
    }

    private function updatePayment(array $post): void {
        $booking_id = (int)($post['booking_id'] ?? 0);
        $payment    = $post['payment_status'] ?? '';
        $allowed    = ['pending', 'paid', 'failed'];
        
        if ($booking_id && in_array($payment, $allowed)) {
            $stmt = $this->pdo->prepare("UPDATE bookings SET payment_status = ? WHERE id = ?");
            $stmt->execute([$payment, $booking_id]);
            $_SESSION['flash_success'] = "Booking #{$booking_id} payment status updated to " . ucfirst($payment) . ".";
        } else {
            $_SESSION['flash_error'] = "Invalid payment status update request.";
        }
    }

    public function deleteBooking(int $id): void {
        if ($id > 0) {
            $stmt = $this->pdo->prepare("DELETE FROM bookings WHERE id = ?");
            $stmt->execute([$id]);
            $_SESSION['flash_success'] = "Booking #{$id} deleted successfully.";
        }
    }

    public function getFilteredBookings(array $get): array {
        $status_filter  = $get['status'] ?? '';
        $payment_filter = $get['payment'] ?? '';
        $search         = trim($get['search'] ?? '');

        $where_clauses = [];
        $params        = [];

        if ($status_filter) {
            $where_clauses[] = "b.status = ?";
            $params[] = $status_filter;
        }
        if ($payment_filter) {
            $where_clauses[] = "b.payment_status = ?";
            $params[] = $payment_filter;
        }
        if ($search) {
            $where_clauses[] = "(u.name LIKE ? OR u.email LIKE ? OR p.name LIKE ?)";
            $search_param = "%{$search}%";
            $params[] = $search_param;
            $params[] = $search_param;
            $params[] = $search_param;
        }

        $where_sql = '';
        if (!empty($where_clauses)) {
            $where_sql = "WHERE " . implode(" AND ", $where_clauses);
        }

        $stmt = $this->pdo->prepare("
            SELECT b.*, u.name AS user_name, u.email AS user_email, p.name AS package_name, p.duration_days
            FROM bookings b
            JOIN users u ON b.user_id = u.id
            JOIN packages p ON b.package_id = p.id
            $where_sql
            ORDER BY b.created_at DESC
        ");
        $stmt->execute($params);
        return $stmt->fetchAll();
    }
}
