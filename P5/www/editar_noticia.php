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

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$noticiaModel = new NoticiaModel($pdo);
$noticia = $noticiaModel->getById($id);

if (!$noticia) {
    die('Noticia no encontrada.');
}

$imagenModel  = new ImagenModel($pdo);
$lugarModel   = new LugarModel($pdo);
$hashtagModel = new HashtagModel($pdo);

$imagenes = $imagenModel->getByNoticiaId($id);
$lugares  = $lugarModel->getAll();
$hashtags = $hashtagModel->getByNoticiaId($id);
$hashtags_str = implode(', ', array_column($hashtags, 'nombre'));

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $accion = $_POST['accion'] ?? 'guardar';

    if ($accion === 'portada') {
        $id_imagen = (int)($_POST['id_imagen'] ?? 0);
        if ($id_imagen > 0) {
            $imagenModel->setPortada($id, $id_imagen);
        }
        $pdo = null;
        header('Location: editar_noticia.php?id=' . $id);
        exit;
    }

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
        $noticiaModel->update($id, $titulo, $fecha, $tipo, $concejalia, $personas, $descripcion, $id_lugar);

        $nombres = $hashtags_raw !== '' ? array_map('trim', explode(',', $hashtags_raw)) : [];
        $hashtagModel->setHashtagsNoticia($id, $nombres);

        if (!empty($_FILES['imagen']['name'])) {
            $ext = pathinfo($_FILES['imagen']['name'], PATHINFO_EXTENSION);
            $ruta = 'imgs/articulos/' . uniqid('noticia_') . '.' . $ext;
            move_uploaded_file($_FILES['imagen']['tmp_name'], $ruta);
            $alt = htmlspecialchars(trim($_POST['imagen_alt'] ?? $titulo));
            $sinPortada = empty(array_filter($imagenes, fn($i) => $i['es_portada']));
            $imagenModel->insert($id, $ruta, $alt, $sinPortada);
        }

        $pdo = null;
        header('Location: noticia.php?id=' . $id);
        exit;
    }
}

$pdo = null;

echo $twig->render('editar_noticia.twig', [
    'noticia'     => $noticia,
    'imagenes'    => $imagenes,
    'lugares'     => $lugares,
    'hashtags_str'=> $hashtags_str,
    'error'       => $error,
]);
