<?php

class HashtagModel {
    private PDO $pdo;

    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
    }

    public function getByNoticiaId(int $id_noticia): array {
        $stmt = $this->pdo->prepare(
            "SELECT h.id, h.nombre
             FROM hashtags h
             JOIN noticia_hashtag nh ON h.id = nh.id_hashtag
             WHERE nh.id_noticia = :id_noticia
             ORDER BY h.nombre"
        );
        $stmt->execute(['id_noticia' => $id_noticia]);
        return $stmt->fetchAll();
    }

    public function getAll(): array {
        $stmt = $this->pdo->query("SELECT * FROM hashtags ORDER BY nombre");
        return $stmt->fetchAll();
    }

    public function findOrCreate(string $nombre): int {
        $nombre = strtolower(trim($nombre));
        $stmt = $this->pdo->prepare("SELECT id FROM hashtags WHERE nombre = :nombre");
        $stmt->execute(['nombre' => $nombre]);
        $row = $stmt->fetch();
        if ($row) {
            return $row['id'];
        }
        $stmt = $this->pdo->prepare("INSERT INTO hashtags (nombre) VALUES (:nombre)");
        $stmt->execute(['nombre' => $nombre]);
        return (int)$this->pdo->lastInsertId();
    }

    public function setHashtagsNoticia(int $id_noticia, array $nombres): void {
        $stmt = $this->pdo->prepare("DELETE FROM noticia_hashtag WHERE id_noticia = :id_noticia");
        $stmt->execute(['id_noticia' => $id_noticia]);

        foreach ($nombres as $nombre) {
            $nombre = trim($nombre);
            if ($nombre === '') continue;
            $id_hashtag = $this->findOrCreate($nombre);
            $stmt = $this->pdo->prepare(
                "INSERT IGNORE INTO noticia_hashtag (id_noticia, id_hashtag) VALUES (:id_noticia, :id_hashtag)"
            );
            $stmt->execute(['id_noticia' => $id_noticia, 'id_hashtag' => $id_hashtag]);
        }
    }
}
