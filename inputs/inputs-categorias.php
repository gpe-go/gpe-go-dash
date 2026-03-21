<?php
session_start();
header('Content-Type: application/json');

require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/funciones.php';
verificarSesion();
verificarRol();

$action = $_GET['action'] ?? $_POST['action'] ?? '';
$input = json_decode(file_get_contents('php://input'), true) ?? [];

switch ($action) {
    case 'listar':
        echo json_encode(apiCallConSesion('modulo=categorias&action=listar'));
        break;

    case 'crear':
        $data = [
            'nombre' => $input['nombre'] ?? '',
            'descripcion' => $input['descripcion'] ?? ''
        ];
        echo json_encode(apiCallConSesion('modulo=categorias&action=crear', 'POST', $data));
        break;

    case 'editar':
        $id = $input['id'] ?? '';
        $data = [];
        if (isset($input['nombre'])) $data['nombre'] = $input['nombre'];
        if (isset($input['descripcion'])) $data['descripcion'] = $input['descripcion'];
        echo json_encode(apiCallConSesion("modulo=categorias&action=editar&id=$id", 'PUT', $data));
        break;

    case 'eliminar':
        $id = $input['id'] ?? '';
        echo json_encode(apiCallConSesion("modulo=categorias&action=eliminar&id=$id", 'DELETE'));
        break;

    default:
        http_response_code(400);
        echo json_encode(['success' => false, 'error' => 'Accion no valida']);
        break;
}
