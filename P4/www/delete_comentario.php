<?php

require_once 'sesion.php';
require_once 'database.php';
require_once 'models/ComentarioModel.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'error' => 'Método no permitido.']);
    exit;
}

if (!esModerador() && !esSuperusuario()) {
    echo json_encode(['success' => false, 'error' => 'Sin permisos.']);
    exit;
}

$id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
if ($id <= 0) {
    echo json_encode(['success' => false, 'error' => 'ID inválido.']);
    exit;
}

$desde_listado = isset($_POST['desde_listado']);

try {
    $comentarioModel = new ComentarioModel($pdo);
    $comentarioModel->delete($id);
    $pdo = null;

    if ($desde_listado) {
        header('Location: gestionar_comentarios.php');
        exit;
    }
    echo json_encode(['success' => true]);
} catch (PDOException $e) {
    if ($desde_listado) {
        header('Location: gestionar_comentarios.php');
        exit;
    }
    echo json_encode(['success' => false, 'error' => 'Error en la base de datos.']);
}
