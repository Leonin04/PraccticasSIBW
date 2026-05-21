<?php

require_once 'sesion.php';

if (!esModerador() && !esSuperusuario()) {
    header('Location: portada.php');
    exit;
}

require_once 'database.php';
require_once 'vendor/autoload.php';
require_once 'models/ComentarioModel.php';

$loader = new \Twig\Loader\FilesystemLoader('templates');
$twig = new \Twig\Environment($loader);
$twig->addGlobal('sesion_usuario', $_SESSION['usuario'] ?? null);

$busqueda = trim($_GET['q'] ?? '');

$comentarioModel = new ComentarioModel($pdo);
$comentarios = $comentarioModel->getAll($busqueda);
$pdo = null;

echo $twig->render('gestionar_comentarios.twig', [
    'comentarios' => $comentarios,
    'busqueda'    => $busqueda,
]);
