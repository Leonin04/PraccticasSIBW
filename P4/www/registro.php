<?php

require_once 'sesion.php';

if (estaLogueado()) {
    header('Location: portada.php');
    exit;
}

require_once 'database.php';
require_once 'vendor/autoload.php';
require_once 'models/UsuarioModel.php';

$loader = new \Twig\Loader\FilesystemLoader('templates');
$twig = new \Twig\Environment($loader);
$twig->addGlobal('sesion_usuario', $_SESSION['usuario'] ?? null);

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre    = htmlspecialchars(trim($_POST['nombre'] ?? ''));
    $usuario   = htmlspecialchars(trim($_POST['usuario'] ?? ''));
    $email     = filter_var(trim($_POST['email'] ?? ''), FILTER_SANITIZE_EMAIL);
    $pass1     = $_POST['contrasena'] ?? '';
    $pass2     = $_POST['contrasena2'] ?? '';

    if (empty($nombre) || empty($usuario) || empty($email) || empty($pass1)) {
        $error = 'Todos los campos son obligatorios.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'El email no tiene un formato válido.';
    } elseif ($pass1 !== $pass2) {
        $error = 'Las contraseñas no coinciden.';
    } elseif (strlen($pass1) < 6) {
        $error = 'La contraseña debe tener al menos 6 caracteres.';
    } else {
        try {
            $usuarioModel = new UsuarioModel($pdo);

            if ($usuarioModel->getByUsuario($usuario)) {
                $error = 'Ese nombre de usuario ya está en uso.';
            } elseif ($usuarioModel->getByEmail($email)) {
                $error = 'Ese email ya está registrado.';
            } else {
                $usuarioModel->insert($nombre, $usuario, $email, $pass1);
                $pdo = null;
                header('Location: login.php?registro=ok');
                exit;
            }
        } catch (PDOException $e) {
            $error = 'Error al registrar el usuario. Inténtalo de nuevo.';
        }
    }
}

echo $twig->render('registro.twig', ['error' => $error]);
