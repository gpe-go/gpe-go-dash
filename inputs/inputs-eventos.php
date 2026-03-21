<?php

header('Content-Type: application/json');

require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/funciones.php';
verificarSesion();
verificarRol();

$action = $_GET['action'] ?? $_POST['action'] ?? '';
$input = json_decode(file_get_contents('php://input'), true) ?? [];

$pagina = $_GET['pagina'] ?? 1;
$por_pagina = $_GET['por_pagina'] ?? 10;
$tipo = $_GET['tipo'] ?? '';
$busqueda = $_GET['busqueda'] ?? '';

switch ($action) {
    case 'listar':
        $endpoint = "modulo=eventos&action=listar&pagina=$pagina&por_pagina=$por_pagina";
        if ($tipo) $endpoint .= "&tipo=$tipo";
        if ($busqueda) $endpoint .= '&busqueda=' . urlencode($busqueda);
        $id_categoria_evento = $_GET['id_categoria_evento'] ?? '';
        if ($id_categoria_evento) $endpoint .= "&id_categoria_evento=$id_categoria_evento";
        $endpoint .= '&incluir_no_publicados=1';
        echo json_encode(apiCallConSesion($endpoint));
        break;

    case 'listar_categorias':
        echo json_encode(apiCallConSesion('modulo=categorias_eventos&action=listar'));
        break;

    case 'ver':
        $id = $_GET['id'] ?? $input['id'] ?? '';
        echo json_encode(apiCallConSesion("modulo=eventos&action=ver&id=$id"));
        break;

    case 'crear':
        $data = [];
        foreach (['titulo', 'descripcion', 'fecha_inicio', 'fecha_fin', 'tipo', 'id_lugar', 'id_categoria_evento', 'publicado'] as $campo) {
            if (isset($input[$campo])) $data[$campo] = $input[$campo];
        }
        echo json_encode(apiCallConSesion('modulo=eventos&action=crear', 'POST', $data));
        break;

    case 'editar':
        $id = $input['id'] ?? '';
        $data = [];
        foreach (['titulo', 'descripcion', 'fecha_inicio', 'fecha_fin', 'tipo', 'id_lugar', 'id_categoria_evento', 'publicado'] as $campo) {
            if (isset($input[$campo])) $data[$campo] = $input[$campo];
        }
        echo json_encode(apiCallConSesion("modulo=eventos&action=editar&id=$id", 'PUT', $data));
        break;

    case 'eliminar':
        $id = $input['id'] ?? '';
        echo json_encode(apiCallConSesion("modulo=eventos&action=eliminar&id=$id", 'DELETE'));
        break;

    default:
        http_response_code(400);
        echo json_encode(['success' => false, 'error' => 'Accion no valida']);
        break;
}
