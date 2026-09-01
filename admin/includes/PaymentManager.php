<?php

class PaymentManager {
    private PDO $pdo;

    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
    }

    public function handlePost(array $post): void {
        if (isset($post['action']) && $post['action'] === 'update_payment') {
            $this->updatePayment($post);
        }
    }

    private function updatePayment(array $post): void {
        $booking_id = (int)($post['booking_id'] ?? 0);
        $payment    = $post['payment_status'] ?? '';
        $allowed    = ['pending', 'paid', 'failed'];
        
        if ($booking_id && in_array($payment, $allowed)) {
            $stmt = $this->pdo->prepare("UPDATE bookings SET payment_status = ? WHERE id = ?");
            $stmt->execute([$payment, $booking_id]);
            $_SESSION['flash_success'] = "Payment status updated to " . ucfirst($payment) . " for booking #{$booking_id}.";
        } else {
            $_SESSION['flash_error'] = "Invalid payment update request.";
        }
    }

    public function getPaymentStats(): array {
        $collected = $this->pdo->query("SELECT COALESCE(SUM(total_price), 0) FROM bookings WHERE payment_status = 'paid'")->fetchColumn();
        $pending   = $this->pdo->query("SELECT COALESCE(SUM(total_price), 0) FROM bookings WHERE payment_status = 'pending'")->fetchColumn();
        $failed    = $this->pdo->query("SELECT COALESCE(SUM(total_price), 0) FROM bookings WHERE payment_status = 'failed'")->fetchColumn();
        
        return compact('collected', 'pending', 'failed');
    }

    public function getPayments(): array {
        return $this->pdo->query("
            SELECT b.id, b.total_price, b.payment_status, b.created_at,
                   u.name AS user_name, u.email AS user_email,
                   p.name AS package_name
            FROM bookings b
            JOIN users u ON b.user_id = u.id
            JOIN packages p ON b.package_id = p.id
            ORDER BY b.created_at DESC
        ")->fetchAll();
    }
}
