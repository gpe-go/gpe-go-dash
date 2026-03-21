<?php

function verificarSesion() {
    if (!isset($_SESSION['token']) || !isset($_SESSION['usuario'])) {
        header('Location: index.php');
        exit;
    }
}

function verificarRol() {
    $rol = $_SESSION['usuario']['rol'] ?? '';
    if (!in_array($rol, ROLES_PERMITIDOS)) {
        session_destroy();
        header('Location: index.php?error=sin_permisos');
        exit;
    }
}

function cerrarSesion() {
    session_destroy();
    header('Location: index.php');
    exit;
}

function esAdmin() {
    return ($_SESSION['usuario']['rol'] ?? '') === 'admin';
}
