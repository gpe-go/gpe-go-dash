<?php
session_start();
header('Content-Type: application/json');

require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/funciones.php';
verificarSesion();
verificarRol();

$action = $_GET['action'] ?? $_POST['action'] ?? '';
$input = json_decode(file_get_contents('php://input'), true) ?? [];

$pagina = $_GET['pagina'] ?? 1;
$por_pagina = $_GET['por_pagina'] ?? 10;
$estado = $_GET['estado'] ?? 'pendiente';

switch ($action) {
    case 'listar':
        $endpoint = "modulo=reportes&action=listar&estado=$estado&pagina=$pagina&por_pagina=$por_pagina";
        echo json_encode(apiCallConSesion($endpoint));
        break;

    case 'revisar':
        $id = $input['id'] ?? '';
        $nuevoEstado = $input['estado'] ?? '';
        echo json_encode(apiCallConSesion("modulo=reportes&action=revisar&id=$id", 'PUT', ['estado' => $nuevoEstado]));
        break;

    default:
        http_response_code(400);
        echo json_encode(['success' => false, 'error' => 'Accion no valida']);
        break;
}
