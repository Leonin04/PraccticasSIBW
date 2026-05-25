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

    public function getById(int $id): array|false {
        $stmt = $this->pdo->prepare("SELECT * FROM comentarios WHERE id = :id");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }

    public function getAll(string $busqueda = ''): array {
        if ($busqueda !== '') {
            $stmt = $this->pdo->prepare(
                "SELECT c.*, n.titulo AS titulo_noticia
                 FROM comentarios c
                 JOIN noticias n ON c.id_noticia = n.id
                 WHERE c.texto LIKE :busqueda_texto OR c.nombre LIKE :busqueda_nombre
                 ORDER BY c.fecha DESC"
            );
            $stmt->execute([
                'busqueda_texto'  => '%' . $busqueda . '%',
                'busqueda_nombre' => '%' . $busqueda . '%',
            ]);
        } else {
            $stmt = $this->pdo->query(
                "SELECT c.*, n.titulo AS titulo_noticia
                 FROM comentarios c
                 JOIN noticias n ON c.id_noticia = n.id
                 ORDER BY c.fecha DESC"
            );
        }
        return $stmt->fetchAll();
    }

    public function insert(int $id_noticia, string $nombre, string $email, string $texto): array {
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

        $id = (int)$this->pdo->lastInsertId();
        $stmt2 = $this->pdo->prepare("SELECT fecha FROM comentarios WHERE id = :id");
        $stmt2->execute(['id' => $id]);
        return ['id' => $id, 'fecha' => $stmt2->fetchColumn()];
    }

    public function update(int $id, string $texto): void {
        $stmt = $this->pdo->prepare(
            "UPDATE comentarios SET texto = :texto, editado = TRUE WHERE id = :id"
        );
        $stmt->execute(['texto' => $texto, 'id' => $id]);
    }

    public function delete(int $id): void {
        $stmt = $this->pdo->prepare("DELETE FROM comentarios WHERE id = :id");
        $stmt->execute(['id' => $id]);
    }
}
