<?php

require_once 'sesion.php';
require_once 'database.php';
require_once 'models/ComentarioModel.php';

header('Content-Type: application/json');

if (!estaLogueado()) {
    echo json_encode(['success' => false, 'error' => 'Debes iniciar sesión para comentar.']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'error' => 'Método no permitido.']);
    exit;
}

$id_noticia = isset($_POST['id_noticia']) ? (int)$_POST['id_noticia'] : 0;
$nombre     = isset($_POST['nombre']) ? htmlspecialchars(trim($_POST['nombre'])) : '';
$email      = isset($_POST['email']) ? filter_var(trim($_POST['email']), FILTER_SANITIZE_EMAIL) : '';
$texto      = isset($_POST['texto']) ? htmlspecialchars(trim($_POST['texto'])) : '';

if ($id_noticia <= 0 || empty($nombre) || empty($email) || empty($texto)) {
    echo json_encode(['success' => false, 'error' => 'Faltan datos obligatorios.']);
    exit;
}

try {
    $comentarioModel = new ComentarioModel($pdo);
    $resultado = $comentarioModel->insert($id_noticia, $nombre, $email, $texto);
    $pdo = null;

    echo json_encode(['success' => true, 'id' => $resultado['id'], 'fecha' => $resultado['fecha']]);
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'error' => 'Error en la base de datos: ' . $e->getMessage()]);
}
