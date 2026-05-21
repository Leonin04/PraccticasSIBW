<?php

require_once 'vendor/autoload.php';
require_once 'database.php';
require_once 'models/NoticiaModel.php';
require_once 'models/ImagenModel.php';
require_once 'models/ComentarioModel.php';
require_once 'models/LugarModel.php';

$loader = new \Twig\Loader\FilesystemLoader('templates');
$twig = new \Twig\Environment($loader);

try {
    $id = isset($_GET['id']) ? (int)$_GET['id'] : 1;

    $noticiaModel = new NoticiaModel($pdo);
    $noticia = $noticiaModel->getById($id);

    if (!$noticia) {
        die("La noticia no existe.");
    }

    $imagenModel = new ImagenModel($pdo);
    $imagenes = $imagenModel->getByNoticiaId($id);

    $comentarioModel = new ComentarioModel($pdo);
    $comentarios = $comentarioModel->getByNoticiaId($id);

    $lugarModel = new LugarModel($pdo);
    $lugares = $lugarModel->getAll();

    $pdo = null;

    echo $twig->render('noticia.twig', [
        'noticia'     => $noticia,
        'imagenes'    => $imagenes,
        'comentarios' => json_encode($comentarios, JSON_PRETTY_PRINT),
        'localidades' => json_encode($lugares, JSON_UNESCAPED_UNICODE),
        'imprimir'    => false,
    ]);
} catch (PDOException $e) {
    echo "Error al cargar las noticias: " . $e->getMessage();
}
