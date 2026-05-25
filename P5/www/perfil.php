<?php

require_once 'sesion.php';
requireLogin();

require_once 'database.php';
require_once 'vendor/autoload.php';
require_once 'models/UsuarioModel.php';

$loader = new \Twig\Loader\FilesystemLoader('templates');
$twig = new \Twig\Environment($loader);
$twig->addGlobal('sesion_usuario', $_SESSION['usuario'] ?? null);

$error   = '';
$success = '';
$usuarioModel = new UsuarioModel($pdo);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $accion = $_POST['accion'] ?? '';

    if ($accion === 'datos') {
        $nombre = htmlspecialchars(trim($_POST['nombre'] ?? ''));
        $email  = filter_var(trim($_POST['email'] ?? ''), FILTER_SANITIZE_EMAIL);

        if (empty($nombre) || empty($email)) {
            $error = 'Nombre y email son obligatorios.';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = 'El email no tiene un formato válido.';
        } else {
            $usuarioModel->updateDatos($_SESSION['usuario']['id'], $nombre, $email);
            $_SESSION['usuario']['nombre'] = $nombre;
            $_SESSION['usuario']['email']  = $email;
            $success = 'Datos actualizados correctamente.';
        }

    } elseif ($accion === 'contrasena') {
        $actual = $_POST['contrasena_actual'] ?? '';
        $nueva  = $_POST['contrasena_nueva']  ?? '';
        $nueva2 = $_POST['contrasena_nueva2'] ?? '';

        $user = $usuarioModel->getByUsuario($_SESSION['usuario']['usuario']);

        if (!password_verify($actual, $user['contrasena'])) {
            $error = 'La contraseña actual no es correcta.';
        } elseif (strlen($nueva) < 6) {
            $error = 'La nueva contraseña debe tener al menos 6 caracteres.';
        } elseif ($nueva !== $nueva2) {
            $error = 'Las contraseñas nuevas no coinciden.';
        } else {
            $usuarioModel->updateContrasena($_SESSION['usuario']['id'], $nueva);
            $success = 'Contraseña cambiada correctamente.';
        }

    } elseif ($accion === 'eliminar') {
        if (esSuperusuario() && $usuarioModel->countSuperusuarios() <= 1) {
            $error = 'No puedes eliminar tu cuenta: eres el único superusuario del sistema.';
        } else {
            $usuarioModel->delete($_SESSION['usuario']['id']);
            $pdo = null;
            session_destroy();
            header('Location: portada.php');
            exit;
        }
    }
}

$pdo = null;

echo $twig->render('perfil.twig', [
    'error'   => $error,
    'success' => $success,
]);
