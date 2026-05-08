<?php

header('Content-Type: application/json');

require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/funciones.php';
verificarSesion();
verificarRol();

$action = $_GET['action'] ?? $_POST['action'] ?? '';
$input = json_decode(file_get_contents('php://input'), true) ?? [];

$pagina = $_GET['pagina'] ?? $input['pagina'] ?? 1;
$por_pagina = $_GET['por_pagina'] ?? $input['por_pagina'] ?? 10;
$busqueda = $_GET['busqueda'] ?? '';
$id_categoria = $_GET['id_categoria'] ?? '';

switch ($action) {
    case 'listar':
        $endpoint = "modulo=lugares&action=listar&pagina=$pagina&por_pagina=$por_pagina";
        if ($busqueda) $endpoint .= '&busqueda=' . urlencode($busqueda);
        if ($id_categoria) $endpoint .= "&id_categoria=$id_categoria";
        echo json_encode(apiCallConSesion($endpoint));
        break;

    case 'listar_todos':
        $endpoint = "modulo=lugares&action=listar_todos&pagina=$pagina&por_pagina=$por_pagina";
        if ($busqueda) $endpoint .= '&busqueda=' . urlencode($busqueda);
        echo json_encode(apiCallConSesion($endpoint));
        break;

    case 'listar_pendientes':
        $endpoint = "modulo=lugares&action=listar_pendientes&pagina=$pagina&por_pagina=$por_pagina";
        echo json_encode(apiCallConSesion($endpoint));
        break;

    case 'listar_rechazados':
        $endpoint = "modulo=lugares&action=listar_rechazados&pagina=$pagina&por_pagina=$por_pagina";
        echo json_encode(apiCallConSesion($endpoint));
        break;

    case 'ver':
        $id = $_GET['id'] ?? $input['id'] ?? '';
        echo json_encode(apiCallConSesion("modulo=lugares&action=ver&id=$id"));
        break;

    case 'aprobar':
        $id = $input['id'] ?? '';
        echo json_encode(apiCallConSesion("modulo=lugares&action=aprobar&id=$id", 'PUT'));
        break;

    case 'rechazar':
        $id = $input['id'] ?? '';
        $data = [];
        if (isset($input['motivo_rechazo'])) $data['motivo_rechazo'] = $input['motivo_rechazo'];
        echo json_encode(apiCallConSesion("modulo=lugares&action=rechazar&id=$id", 'PUT', $data));
        break;

    case 'editar':
        $id = $input['id'] ?? '';
        $data = [];
        foreach (['nombre', 'descripcion', 'direccion', 'telefono', 'id_categoria'] as $campo) {
            if (isset($input[$campo])) $data[$campo] = $input[$campo];
        }
        echo json_encode(apiCallConSesion("modulo=lugares&action=editar&id=$id", 'PUT', $data));
        break;

    case 'eliminar':
        $id = $input['id'] ?? '';
        echo json_encode(apiCallConSesion("modulo=lugares&action=eliminar&id=$id", 'DELETE'));
        break;

    default:
        http_response_code(400);
        echo json_encode(['success' => false, 'error' => 'Accion no valida']);
        break;
}
