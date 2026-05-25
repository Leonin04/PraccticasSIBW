<?php

require_once 'sesion.php';

if (!esGestor() && !esSuperusuario()) {
    http_response_code(403);
    exit;
}

require_once 'database.php';
require_once 'models/NoticiaModel.php';

header('Content-Type: application/json; charset=utf-8');

$q_titulo      = trim($_GET['q_titulo'] ?? '');
$q_descripcion = trim($_GET['q_descripcion'] ?? '');

$noticiaModel = new NoticiaModel($pdo);
$noticias = $noticiaModel->getAllForAdmin($q_titulo, $q_descripcion);
$pdo = null;

echo json_encode($noticias);
