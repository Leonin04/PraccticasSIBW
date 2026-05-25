<?php

require_once 'sesion.php';
require_once 'database.php';
require_once 'vendor/autoload.php';

require_once 'models/NoticiaModel.php';

$loader = new \Twig\Loader\FilesystemLoader('templates');
$twig = new \Twig\Environment($loader);
$twig->addGlobal('sesion_usuario', $_SESSION['usuario'] ?? null);

try {
    $noticiaModel = new NoticiaModel($pdo);
    $noticias = $noticiaModel->getAll();
    $pdo = null;

    echo $twig->render('portada.twig', ['noticias' => $noticias]);
} catch (PDOException $e) {
    echo "Error al cargar las noticias: " . $e->getMessage();
}
