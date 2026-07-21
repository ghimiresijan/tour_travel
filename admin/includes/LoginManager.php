<?php

class LoginManager {
    private PDO $pdo;

    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
    }

    public function processLogin(string $email, string $password): array {
        $result = ['error' => ''];

        $stmt = $this->pdo->prepare("SELECT * FROM users WHERE email = ? LIMIT 1");
        $stmt->execute([$email]);
        $row = $stmt->fetch();

        if ($row && password_verify($password, $row['password'])) {
            if ($row['role'] !== 'admin') {
                $result['error'] = 'Access denied. Administrator privileges required.';
            } else {
                $_SESSION['user_id']   = $row['id'];
                $_SESSION['user_name'] = $row['name'];
                $_SESSION['role']      = $row['role'];
                $result['success']     = true;
            }
        } else {
            $result['error'] = ($row) ? 'Invalid credentials.' : 'Email not found.';
        }
        
        return $result;
    }
}
