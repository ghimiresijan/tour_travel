<?php

class UserManager {
    private PDO $pdo;

    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
    }

    public function getUsers(): array {
        return $this->pdo->query("SELECT *, (SELECT COUNT(*) FROM bookings WHERE user_id = users.id) AS booking_count FROM users ORDER BY id DESC")->fetchAll();
    }

    public function deleteUser(int $id, int $currentUserId): void {
        if ($id !== $currentUserId) {
            $this->pdo->prepare("DELETE FROM users WHERE id = ? AND role != 'admin'")->execute([$id]);
            $_SESSION['flash_success'] = "User account #{$id} has been deleted successfully.";
        } else {
            $_SESSION['flash_error'] = "You cannot delete your own active administrator account.";
        }
    }

    public function toggleBlock(int $id, int $currentUserId): void {
        if ($id === $currentUserId) {
            $_SESSION['flash_error'] = "You cannot block your own administrator account.";
            return;
        }

        $stmt = $this->pdo->prepare("SELECT role, is_blocked FROM users WHERE id = ?");
        $stmt->execute([$id]);
        $user = $stmt->fetch();

        if (!$user) {
            $_SESSION['flash_error'] = "User account #{$id} was not found.";
            return;
        }
        if ($user['role'] === 'admin') {
            $_SESSION['flash_error'] = "Administrator accounts cannot be blocked.";
            return;
        }

        $newStatus = $user['is_blocked'] ? 0 : 1;
        $this->pdo->prepare("UPDATE users SET is_blocked = ? WHERE id = ?")->execute([$newStatus, $id]);

        $_SESSION['flash_success'] = $newStatus
            ? "User account #{$id} has been blocked."
            : "User account #{$id} has been unblocked.";
    }
}
