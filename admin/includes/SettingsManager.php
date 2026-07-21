<?php

class SettingsManager {
    private PDO $pdo;

    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
    }

    public function handlePost(array $post, int $user_id): array {
        $result = ['error' => '', 'success' => ''];
        
        if (isset($post['action']) && $post['action'] === 'update_profile') {
            $name  = trim($post['name'] ?? '');
            $email = trim($post['email'] ?? '');
            $phone = trim($post['phone'] ?? '');
            
            if (empty($name) || empty($email)) {
                $result['error'] = 'Name and email are required fields.';
            } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $result['error'] = 'Please enter a valid email address.';
            } else {
                // Check if email already used by someone else
                $stmt = $this->pdo->prepare("SELECT id FROM users WHERE email = ? AND id != ?");
                $stmt->execute([$email, $user_id]);
                if ($stmt->fetch()) {
                    $result['error'] = 'This email is already registered by another account.';
                } else {
                    $stmt = $this->pdo->prepare("UPDATE users SET name = ?, email = ?, phone = ? WHERE id = ?");
                    $stmt->execute([$name, $email, $phone, $user_id]);
                    $_SESSION['user_name'] = $name; // Update active session name
                    $result['success'] = 'Profile details updated successfully.';
                }
            }
        }
        
        if (isset($post['action']) && $post['action'] === 'update_password') {
            $current_password = $post['current_password'] ?? '';
            $new_password     = $post['new_password'] ?? '';
            $confirm_password = $post['confirm_password'] ?? '';
            
            if (empty($current_password) || empty($new_password) || empty($confirm_password)) {
                $result['error'] = 'Please fill in all password fields.';
            } elseif ($new_password !== $confirm_password) {
                $result['error'] = 'New passwords do not match.';
            } elseif (strlen($new_password) < 6) {
                $result['error'] = 'New password must be at least 6 characters long.';
            } else {
                // Verify current password
                $stmt = $this->pdo->prepare("SELECT password FROM users WHERE id = ?");
                $stmt->execute([$user_id]);
                $current_hash = $stmt->fetchColumn();
                
                if (!password_verify($current_password, $current_hash)) {
                    $result['error'] = 'Current password verification failed.';
                } else {
                    $new_hash = password_hash($new_password, PASSWORD_DEFAULT);
                    $stmt = $this->pdo->prepare("UPDATE users SET password = ? WHERE id = ?");
                    $stmt->execute([$new_hash, $user_id]);
                    $result['success'] = 'Password updated successfully.';
                }
            }
        }
        
        return $result;
    }

    public function getUser(int $user_id): array {
        $stmt = $this->pdo->prepare("SELECT * FROM users WHERE id = ?");
        $stmt->execute([$user_id]);
        return $stmt->fetch();
    }
}
