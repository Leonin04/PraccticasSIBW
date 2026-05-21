<?php

require_once 'database.php';
require_once 'vendor/autoload.php';

require_once 'models/NoticiaModel.php';
require_once 'models/ImagenModel.php';
require_once 'models/ComentarioModel.php';
require_once 'models/LugarModel.php';
require_once 'models/HashtagModel.php';
require_once 'sesion.php';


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

    $comentarioModel = new ComentarioModel($pdo);
    $comentarios = $comentarioModel->getByNoticiaId($id);

    $lugarModel = new LugarModel($pdo);
    $lugares = $lugarModel->getAll();

    $hashtagModel = new HashtagModel($pdo);
    $hashtags = $hashtagModel->getByNoticiaId($id);

    $pdo = null;

    echo $twig->render('noticia.twig', [
        'noticia'     => $noticia,
        'imagenes'    => $imagenes,
        'comentarios' => json_encode($comentarios, JSON_PRETTY_PRINT),
        'localidades' => json_encode($lugares, JSON_UNESCAPED_UNICODE),
        'hashtags'    => $hashtags,
        'imprimir'    => false,
    ]);
} catch (PDOException $e) {
    echo "Error al cargar las noticias: " . $e->getMessage();
}
