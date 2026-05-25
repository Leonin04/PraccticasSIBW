<?php

require_once 'sesion.php';

if (!esGestor() && !esSuperusuario()) {
    header('Location: portada.php');
    exit;
}

require_once 'database.php';
require_once 'models/ImagenModel.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: gestionar_noticias.php');
    exit;
}

$id_imagen   = isset($_POST['id_imagen']) ? (int)$_POST['id_imagen'] : 0;
$id_noticia  = isset($_POST['id_noticia']) ? (int)$_POST['id_noticia'] : 0;

if ($id_imagen > 0) {
    $imagenModel = new ImagenModel($pdo);
    $imagenModel->deleteById($id_imagen);
    $pdo = null;
}

header('Location: editar_noticia.php?id=' . $id_noticia);
exit;
