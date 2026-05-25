<?php

require_once 'sesion.php';

if (!esGestor() && !esSuperusuario()) {
    header('Location: portada.php');
    exit;
}

require_once 'database.php';
require_once 'vendor/autoload.php';
require_once 'models/NoticiaModel.php';
require_once 'models/ImagenModel.php';
require_once 'models/LugarModel.php';
require_once 'models/HashtagModel.php';

$loader = new \Twig\Loader\FilesystemLoader('templates');
$twig = new \Twig\Environment($loader);
$twig->addGlobal('sesion_usuario', $_SESSION['usuario'] ?? null);

$lugarModel = new LugarModel($pdo);
$lugares = $lugarModel->getAll();

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titulo      = htmlspecialchars(trim($_POST['titulo'] ?? ''));
    $fecha       = $_POST['fecha'] ?? '';
    $tipo        = htmlspecialchars(trim($_POST['tipo'] ?? ''));
    $concejalia  = htmlspecialchars(trim($_POST['concejalia'] ?? ''));
    $personas    = htmlspecialchars(trim($_POST['personas'] ?? ''));
    $descripcion = htmlspecialchars(trim($_POST['descripcion'] ?? ''));
    $nombre_lugar = trim($_POST['lugar'] ?? '');
    $id_lugar     = $nombre_lugar !== '' ? $lugarModel->findOrCreate($nombre_lugar) : null;
    $hashtags_raw = trim($_POST['hashtags'] ?? '');

    if (empty($titulo) || empty($fecha) || empty($descripcion)) {
        $error = 'Título, fecha y descripción son obligatorios.';
    } else {
        $noticiaModel = new NoticiaModel($pdo);
        $id = $noticiaModel->insert($titulo, $fecha, $tipo, $concejalia, $personas, $descripcion, $id_lugar);

        if ($hashtags_raw !== '') {
            $hashtagModel = new HashtagModel($pdo);
            $nombres = array_map('trim', explode(',', $hashtags_raw));
            $hashtagModel->setHashtagsNoticia($id, $nombres);
        }

        if (!empty($_FILES['imagen']['name'])) {
            $ext = pathinfo($_FILES['imagen']['name'], PATHINFO_EXTENSION);
            $ruta = 'imgs/articulos/' . uniqid('noticia_') . '.' . $ext;
            move_uploaded_file($_FILES['imagen']['tmp_name'], $ruta);
            $alt = htmlspecialchars(trim($_POST['imagen_alt'] ?? $titulo));
            $imagenModel = new ImagenModel($pdo);
            $imagenModel->insert($id, $ruta, $alt, true);
        }

        $pdo = null;
        header('Location: noticia.php?id=' . $id);
        exit;
    }
}

$pdo = null;

echo $twig->render('crear_noticia.twig', [
    'lugares' => $lugares,
    'error'   => $error,
]);
