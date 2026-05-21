<?php

class ComentarioModel {
    private PDO $pdo;

    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
    }

    public function getByNoticiaId(int $id): array {
        $stmt = $this->pdo->prepare(
            "SELECT * FROM comentarios WHERE id_noticia = :id ORDER BY fecha DESC"
        );
        $stmt->execute(['id' => $id]);
        return $stmt->fetchAll();
    }

    public function insert(int $id_noticia, string $nombre, string $email, string $texto): string {
        $stmt = $this->pdo->prepare(
            "INSERT INTO comentarios (id_noticia, nombre, email, texto, fecha)
             VALUES (:id_noticia, :nombre, :email, :texto, NOW())"
        );
        $stmt->execute([
            'id_noticia' => $id_noticia,
            'nombre'     => $nombre,
            'email'      => $email,
            'texto'      => $texto,
        ]);

        $id = $this->pdo->lastInsertId();
        $stmt2 = $this->pdo->prepare("SELECT fecha FROM comentarios WHERE id = :id");
        $stmt2->execute(['id' => $id]);
        return $stmt2->fetchColumn();
    }
}
