<?php

require_once 'sesion.php';

if (!esGestor() && !esSuperusuario()) {
    http_response_code(403);
    exit;
}

require_once 'database.php';
require_once 'models/NoticiaModel.php';

header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit;
}

$id = (int)($_POST['id'] ?? 0);

if ($id <= 0) {
    http_response_code(400);
    echo json_encode(['error' => 'id invalido']);
    exit;
}

$noticiaModel = new NoticiaModel($pdo);
$nuevoEstado = $noticiaModel->togglePublicado($id);
$pdo = null;

echo json_encode(['publicado' => $nuevoEstado]);
