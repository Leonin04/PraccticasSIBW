<?php

class ImagenModel {
    private PDO $pdo;

    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
    }

    public function getByNoticiaId(int $id): array {
        $stmt = $this->pdo->prepare("SELECT * FROM imagenes WHERE id_noticia = :id");
        $stmt->execute(['id' => $id]);
        return $stmt->fetchAll();
    }
}
