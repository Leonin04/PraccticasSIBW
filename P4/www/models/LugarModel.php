<?php

class LugarModel {
    private PDO $pdo;

    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
    }

    public function getAll(): array {
        $stmt = $this->pdo->query("SELECT nombre_lugar FROM lugares");
        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    }
}
