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

    public function insert(int $id_noticia, string $ruta, string $alt, bool $portada): void {
        $stmt = $this->pdo->prepare(
            "INSERT INTO imagenes (id_noticia, ruta_archivo, descripcion_alt, es_portada)
             VALUES (:id_noticia, :ruta, :alt, :portada)"
        );
        $stmt->execute([
            'id_noticia' => $id_noticia,
            'ruta'       => $ruta,
            'alt'        => $alt,
            'portada'    => $portada ? 1 : 0,
        ]);
    }

    public function deleteById(int $id): void {
        $stmt = $this->pdo->prepare("DELETE FROM imagenes WHERE id = :id");
        $stmt->execute(['id' => $id]);
    }

    public function setPortada(int $id_noticia, int $id_imagen): void {
        $stmt = $this->pdo->prepare(
            "UPDATE imagenes SET es_portada = 0 WHERE id_noticia = :id_noticia"
        );
        $stmt->execute(['id_noticia' => $id_noticia]);

        $stmt = $this->pdo->prepare(
            "UPDATE imagenes SET es_portada = 1 WHERE id = :id"
        );
        $stmt->execute(['id' => $id_imagen]);
    }
}
