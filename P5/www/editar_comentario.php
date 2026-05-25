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

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$error = '';

$comentarioModel = new ComentarioModel($pdo);
$comentario = $comentarioModel->getById($id);

if (!$comentario) {
    die('Comentario no encontrado.');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $texto = htmlspecialchars(trim($_POST['texto'] ?? ''));

    if (empty($texto)) {
        $error = 'El texto no puede estar vacío.';
    } else {
        try {
            $comentarioModel->update($id, $texto);
            $pdo = null;
            header('Location: gestionar_comentarios.php');
            exit;
        } catch (PDOException $e) {
            $error = 'Error al guardar: ' . $e->getMessage();
        }
    }
}

$pdo = null;

echo $twig->render('editar_comentario.twig', [
    'comentario' => $comentario,
    'error'      => $error,
]);
