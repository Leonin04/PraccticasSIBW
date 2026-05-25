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

$error   = '';
$success = isset($_GET['registro']) && $_GET['registro'] === 'ok'
    ? 'Registro completado. Ya puedes iniciar sesión.'
    : '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuario   = trim($_POST['usuario'] ?? '');
    $contrasena = $_POST['contrasena'] ?? '';

    if (empty($usuario) || empty($contrasena)) {
        $error = 'Por favor, rellena todos los campos.';
    } else {
        $usuarioModel = new UsuarioModel($pdo);
        $user = $usuarioModel->getByUsuario($usuario);
        $pdo = null;

        if ($user && password_verify($contrasena, $user['contrasena'])) {
            $_SESSION['usuario'] = [
                'id'      => $user['id'],
                'nombre'  => $user['nombre'],
                'usuario' => $user['usuario'],
                'email'   => $user['email'],
                'tipo'    => $user['tipo'],
            ];
            header('Location: portada.php');
            exit;
        } else {
            $error = 'Usuario o contraseña incorrectos.';
        }
    }
}

echo $twig->render('login.twig', [
    'error'   => $error,
    'success' => $success,
]);
