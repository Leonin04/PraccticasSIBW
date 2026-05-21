<?php

require_once 'sesion.php';
require_once 'database.php';
require_once 'vendor/autoload.php';

require_once 'models/NoticiaModel.php';
require_once 'models/ImagenModel.php';

$loader = new \Twig\Loader\FilesystemLoader('templates');
$twig = new \Twig\Environment($loader);
$twig->addGlobal('sesion_usuario', $_SESSION['usuario'] ?? null);

try {
    $id = isset($_GET['id']) ? (int)$_GET['id'] : 1;

    $noticiaModel = new NoticiaModel($pdo);
    $noticia = $noticiaModel->getById($id);

    if (!$noticia) {
        die("La noticia no existe.");
    }

    $imagenModel = new ImagenModel($pdo);
    $imagenes = $imagenModel->getByNoticiaId($id);

    $pdo = null;

    echo $twig->render('noticia_imprimir.twig', [
        'noticia'  => $noticia,
        'imagenes' => $imagenes,
        'imprimir' => true,
    ]);
} catch (PDOException $e) {
    echo "Error al cargar las noticias: " . $e->getMessage();
}
