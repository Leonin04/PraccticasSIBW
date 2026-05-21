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

    public function findOrCreate(string $nombre): int {
        $nombre = trim($nombre);
        $stmt = $this->pdo->prepare("SELECT id FROM lugares WHERE nombre_lugar = :nombre");
        $stmt->execute(['nombre' => $nombre]);
        $row = $stmt->fetch();
        if ($row) {
            return (int)$row['id'];
        }
        $stmt = $this->pdo->prepare("INSERT INTO lugares (nombre_lugar) VALUES (:nombre)");
        $stmt->execute(['nombre' => $nombre]);
        return (int)$this->pdo->lastInsertId();
    }
}
