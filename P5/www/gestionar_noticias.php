<?php

require_once 'sesion.php';

if (!esGestor() && !esSuperusuario()) {
    header('Location: portada.php');
    exit;
}

require_once 'database.php';
require_once 'vendor/autoload.php';
require_once 'models/NoticiaModel.php';

$loader = new \Twig\Loader\FilesystemLoader('templates');
$twig = new \Twig\Environment($loader);
$twig->addGlobal('sesion_usuario', $_SESSION['usuario'] ?? null);

$q_titulo      = trim($_GET['q_titulo'] ?? '');
$q_descripcion = trim($_GET['q_descripcion'] ?? '');

$noticiaModel = new NoticiaModel($pdo);
$noticias = $noticiaModel->getAllForAdmin($q_titulo, $q_descripcion);
$pdo = null;

echo $twig->render('gestionar_noticias.twig', [
    'noticias'      => $noticias,
    'q_titulo'      => $q_titulo,
    'q_descripcion' => $q_descripcion,
]);
