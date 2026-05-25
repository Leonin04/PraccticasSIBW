<?php

require_once 'sesion.php';

if (!esSuperusuario()) {
    header('Location: portada.php');
    exit;
}

require_once 'database.php';
require_once 'vendor/autoload.php';
require_once 'models/UsuarioModel.php';

$loader = new \Twig\Loader\FilesystemLoader('templates');
$twig = new \Twig\Environment($loader);
$twig->addGlobal('sesion_usuario', $_SESSION['usuario'] ?? null);

$usuarioModel = new UsuarioModel($pdo);
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $accion     = $_POST['accion'] ?? '';
    $id_destino = isset($_POST['id']) ? (int)$_POST['id'] : 0;
    $yo         = $_SESSION['usuario']['id'];

    if ($accion === 'cambiar_tipo' && $id_destino > 0) {
        $nuevo_tipo = (int)($_POST['tipo'] ?? 1);
        $nuevo_tipo = max(1, min(4, $nuevo_tipo));

        // Si se quita superusuario, verificar que quede al menos uno
        if ($nuevo_tipo !== 4) {
            $tipo_actual_stmt = $pdo->prepare("SELECT tipo FROM usuarios WHERE id = :id");
            $tipo_actual_stmt->execute(['id' => $id_destino]);
            $tipo_actual = (int)$tipo_actual_stmt->fetchColumn();

            if ($tipo_actual === 4 && $usuarioModel->countSuperusuarios() <= 1) {
                $error = 'No se puede quitar el rol de superusuario: debe quedar al menos uno.';
            }
        }

        if (!$error) {
            $usuarioModel->updateTipo($id_destino, $nuevo_tipo);
        }

    } elseif ($accion === 'eliminar' && $id_destino > 0) {
        if ($id_destino === $yo) {
            $error = 'No puedes eliminarte a ti mismo desde aquí. Usa "Eliminar mi cuenta" en tu perfil.';
        } else {
            $tipo_stmt = $pdo->prepare("SELECT tipo FROM usuarios WHERE id = :id");
            $tipo_stmt->execute(['id' => $id_destino]);
            $tipo = (int)$tipo_stmt->fetchColumn();

            if ($tipo === 4 && $usuarioModel->countSuperusuarios() <= 1) {
                $error = 'No se puede eliminar el único superusuario del sistema.';
            } else {
                $usuarioModel->delete($id_destino);
            }
        }
    }
}

$usuarios = $usuarioModel->getAll();
$pdo = null;

echo $twig->render('gestionar_usuarios.twig', [
    'usuarios' => $usuarios,
    'error'    => $error,
]);
