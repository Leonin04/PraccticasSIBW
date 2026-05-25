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
             WHERE n.publicado = 1
             ORDER BY n.fecha DESC"
        );
        return $stmt->fetchAll();
    }

    public function getAllForAdmin(string $q_titulo = '', string $q_descripcion = ''): array {
        $where = [];
        $params = [];

        if ($q_titulo !== '') {
            $where[] = 'n.titulo LIKE :q_titulo';
            $params['q_titulo'] = '%' . $q_titulo . '%';
        }
        if ($q_descripcion !== '') {
            $where[] = 'n.descripcion LIKE :q_descripcion';
            $params['q_descripcion'] = '%' . $q_descripcion . '%';
        }

        $sql = "SELECT n.*, l.nombre_lugar
                FROM noticias n
                LEFT JOIN lugares l ON n.id_lugar = l.id";
        if ($where) {
            $sql .= ' WHERE ' . implode(' AND ', $where);
        }
        $sql .= ' ORDER BY n.fecha DESC';

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function buscarPorTitulo(string $q): array {
        $stmt = $this->pdo->prepare(
            "SELECT id, titulo
             FROM noticias
             WHERE titulo LIKE :q AND publicado = 1
             ORDER BY fecha DESC
             LIMIT 10"
        );
        $stmt->execute(['q' => '%' . $q . '%']);
        return $stmt->fetchAll();
    }

    public function togglePublicado(int $id): int {
        $stmt = $this->pdo->prepare(
            "UPDATE noticias SET publicado = 1 - publicado WHERE id = :id"
        );
        $stmt->execute(['id' => $id]);

        $stmt = $this->pdo->prepare("SELECT publicado FROM noticias WHERE id = :id");
        $stmt->execute(['id' => $id]);
        return (int)$stmt->fetchColumn();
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

    public function insert(string $titulo, string $fecha, string $tipo, string $concejalia,
                           string $personas, string $descripcion, ?int $id_lugar): int {
        $stmt = $this->pdo->prepare(
            "INSERT INTO noticias (titulo, fecha, tipo, concejalia, personas, descripcion, id_lugar)
             VALUES (:titulo, :fecha, :tipo, :concejalia, :personas, :descripcion, :id_lugar)"
        );
        $stmt->execute([
            'titulo'      => $titulo,
            'fecha'       => $fecha,
            'tipo'        => $tipo,
            'concejalia'  => $concejalia,
            'personas'    => $personas,
            'descripcion' => $descripcion,
            'id_lugar'    => $id_lugar,
        ]);
        return (int)$this->pdo->lastInsertId();
    }

    public function update(int $id, string $titulo, string $fecha, string $tipo, string $concejalia,
                           string $personas, string $descripcion, ?int $id_lugar): void {
        $stmt = $this->pdo->prepare(
            "UPDATE noticias SET titulo=:titulo, fecha=:fecha, tipo=:tipo,
             concejalia=:concejalia, personas=:personas, descripcion=:descripcion,
             id_lugar=:id_lugar WHERE id=:id"
        );
        $stmt->execute([
            'titulo'      => $titulo,
            'fecha'       => $fecha,
            'tipo'        => $tipo,
            'concejalia'  => $concejalia,
            'personas'    => $personas,
            'descripcion' => $descripcion,
            'id_lugar'    => $id_lugar,
            'id'          => $id,
        ]);
    }

    public function delete(int $id): void {
        $stmt = $this->pdo->prepare("DELETE FROM noticias WHERE id = :id");
        $stmt->execute(['id' => $id]);
    }
}
