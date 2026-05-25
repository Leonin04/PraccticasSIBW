<?php

require_once 'sesion.php';

if (!esGestor() && !esSuperusuario()) {
    header('Location: portada.php');
    exit;
}

require_once 'database.php';
require_once 'models/NoticiaModel.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: gestionar_noticias.php');
    exit;
}

$id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
if ($id > 0) {
    $noticiaModel = new NoticiaModel($pdo);
    $noticiaModel->delete($id);
    $pdo = null;
}

header('Location: gestionar_noticias.php');
exit;
