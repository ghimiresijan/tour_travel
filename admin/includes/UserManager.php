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
}
