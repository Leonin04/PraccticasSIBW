<?php

class UsuarioModel {
    private PDO $pdo;

    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
    }

    public function getByUsuario(string $usuario): array|false {
        $stmt = $this->pdo->prepare("SELECT * FROM usuarios WHERE usuario = :usuario");
        $stmt->execute(['usuario' => $usuario]);
        return $stmt->fetch();
    }

    public function getByEmail(string $email): array|false {
        $stmt = $this->pdo->prepare("SELECT * FROM usuarios WHERE email = :email");
        $stmt->execute(['email' => $email]);
        return $stmt->fetch();
    }

    public function insert(string $nombre, string $usuario, string $email, string $contrasena): void {
        $stmt = $this->pdo->prepare(
            "INSERT INTO usuarios (nombre, usuario, email, contrasena, tipo)
             VALUES (:nombre, :usuario, :email, :contrasena, 1)"
        );
        $stmt->execute([
            'nombre'     => $nombre,
            'usuario'    => $usuario,
            'email'      => $email,
            'contrasena' => password_hash($contrasena, PASSWORD_DEFAULT),
        ]);
    }

    public function updateDatos(int $id, string $nombre, string $email): void {
        $stmt = $this->pdo->prepare(
            "UPDATE usuarios SET nombre = :nombre, email = :email WHERE id = :id"
        );
        $stmt->execute(['nombre' => $nombre, 'email' => $email, 'id' => $id]);
    }

    public function updateContrasena(int $id, string $contrasena): void {
        $stmt = $this->pdo->prepare("UPDATE usuarios SET contrasena = :contrasena WHERE id = :id");
        $stmt->execute([
            'contrasena' => password_hash($contrasena, PASSWORD_DEFAULT),
            'id'         => $id,
        ]);
    }

    public function delete(int $id): void {
        $stmt = $this->pdo->prepare("DELETE FROM usuarios WHERE id = :id");
        $stmt->execute(['id' => $id]);
    }

    public function getAll(): array {
        $stmt = $this->pdo->query("SELECT id, nombre, usuario, email, tipo FROM usuarios ORDER BY tipo DESC, nombre");
        return $stmt->fetchAll();
    }

    public function updateTipo(int $id, int $tipo): void {
        $stmt = $this->pdo->prepare("UPDATE usuarios SET tipo = :tipo WHERE id = :id");
        $stmt->execute(['tipo' => $tipo, 'id' => $id]);
    }

    public function countSuperusuarios(): int {
        $stmt = $this->pdo->query("SELECT COUNT(*) FROM usuarios WHERE tipo = 4");
        return (int)$stmt->fetchColumn();
    }
}
