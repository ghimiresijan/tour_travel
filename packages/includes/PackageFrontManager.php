<?php

class PackageFrontManager {
    private PDO $pdo;

    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
    }

    public function getPackages(string $difficulty = '', string $sort = 'popular', int $page = 1, int $limit = 6): array {
        $where = $difficulty ? "WHERE difficulty = " . $this->pdo->quote($difficulty) : '';
        $order = match($sort) {
            'price_asc'  => 'ORDER BY price ASC',
            'price_desc' => 'ORDER BY price DESC',
            'duration'   => 'ORDER BY duration_days ASC',
            default      => 'ORDER BY id ASC',
        };
        
        // Count total for pagination
        $countSql = "SELECT COUNT(*) FROM packages $where";
        $total = (int) $this->pdo->query($countSql)->fetchColumn();
        $totalPages = ceil($total / $limit);
        
        $offset = ($page - 1) * $limit;
        
        $sql = "SELECT * FROM packages $where $order LIMIT $limit OFFSET $offset";
        $packages = $this->pdo->query($sql)->fetchAll();
        
        return [
            'packages' => $packages,
            'total' => $total,
            'page' => $page,
            'totalPages' => $totalPages
        ];
    }

    public function getPackageById(int $id): ?array {
        $stmt = $this->pdo->prepare("SELECT * FROM packages WHERE id = ?");
        $stmt->execute([$id]);
        $pkg = $stmt->fetch();
        return $pkg ?: null;
    }
}
