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
$id_lugar = $_GET['id_lugar'] ?? '';

switch ($action) {
    case 'listar_todas':
        $endpoint = "modulo=resenas&action=listar_todas&pagina=$pagina&por_pagina=$por_pagina";
        if ($id_lugar) $endpoint .= "&id_lugar=$id_lugar";
        echo json_encode(apiCallConSesion($endpoint));
        break;

    case 'listar':
        if (!$id_lugar) {
            echo json_encode(['success' => false, 'error' => 'Se requiere id_lugar']);
            exit;
        }
        $endpoint = "modulo=resenas&action=listar&id_lugar=$id_lugar&pagina=$pagina&por_pagina=$por_pagina";
        echo json_encode(apiCallConSesion($endpoint));
        break;

    case 'eliminar':
        $id = $input['id'] ?? '';
        echo json_encode(apiCallConSesion("modulo=resenas&action=eliminar&id=$id", 'DELETE'));
        break;

    default:
        http_response_code(400);
        echo json_encode(['success' => false, 'error' => 'Accion no valida']);
        break;
}
