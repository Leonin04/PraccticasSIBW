<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function estaLogueado(): bool {
    return isset($_SESSION['usuario']);
}

function getTipo(): int {
    return $_SESSION['usuario']['tipo'] ?? 0;
}

function esModerador(): bool {
    $tipo = getTipo();
    return $tipo === 2 || $tipo === 4;
}

function esGestor(): bool {
    $tipo = getTipo();
    return $tipo === 3 || $tipo === 4;
}

function esSuperusuario(): bool {
    return getTipo() === 4;
}

function requireLogin(): void {
    if (!estaLogueado()) {
        header('Location: login.php');
        exit;
    }
}
