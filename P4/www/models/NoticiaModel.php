<?php

class NoticiaModel {
    private PDO $pdo;

    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
    }

    public function getAll(): array {
        $stmt = $this->pdo->query(
            "SELECT n.*, l.nombre_lugar, i.ruta_archivo as foto_portada
             FROM noticias n
             LEFT JOIN lugares l ON n.id_lugar = l.id
             LEFT JOIN imagenes i ON n.id = i.id_noticia AND i.es_portada = 1
             ORDER BY n.fecha DESC"
        );
        return $stmt->fetchAll();
    }

    public function getById(int $id): array|false {
        $stmt = $this->pdo->prepare(
            "SELECT n.*, l.nombre_lugar
             FROM noticias n
             LEFT JOIN lugares l ON n.id_lugar = l.id
             WHERE n.id = :id"
        );
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }
}
