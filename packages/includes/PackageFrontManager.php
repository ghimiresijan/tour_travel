<?php

class PackageFrontManager {
    private PDO $pdo;

    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
    }

    public function getPackages(string $difficulty = '', string $sort = 'popular'): array {
        $where = $difficulty ? "WHERE difficulty = " . $this->pdo->quote($difficulty) : '';
        $order = match($sort) {
            'price_asc'  => 'ORDER BY price ASC',
            'price_desc' => 'ORDER BY price DESC',
            'duration'   => 'ORDER BY duration_days ASC',
            default      => 'ORDER BY id ASC',
        };

        return $this->pdo->query("SELECT * FROM packages $where $order")->fetchAll();
    }

    public function getPackageById(int $id): ?array {
        $stmt = $this->pdo->prepare("SELECT * FROM packages WHERE id = ?");
        $stmt->execute([$id]);
        $pkg = $stmt->fetch();
        return $pkg ?: null;
    }
}
