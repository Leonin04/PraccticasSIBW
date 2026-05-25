<?php

require_once 'database.php';
require_once 'models/NoticiaModel.php';

header('Content-Type: application/json; charset=utf-8');

$q = trim($_GET['q'] ?? '');

if ($q === '') {
    echo json_encode([]);
    exit;
}

$noticiaModel = new NoticiaModel($pdo);
$noticias = $noticiaModel->buscarPorTitulo($q);
$pdo = null;

echo json_encode($noticias);
