<?php

header('Content-Type: application/json');

require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/funciones.php';
verificarSesion();
verificarRol();

$action = $_GET['action'] ?? $_POST['action'] ?? '';
$input = json_decode(file_get_contents('php://input'), true) ?? [];

switch ($action) {
    case 'listar':
        echo json_encode(apiCallConSesion('modulo=emergencias&action=listar'));
        break;

    case 'ver':
        $id = $_GET['id'] ?? $input['id'] ?? '';
        echo json_encode(apiCallConSesion("modulo=emergencias&action=ver&id=$id"));
        break;

    case 'crear':
        $data = [
            'nombre' => $input['nombre'] ?? '',
            'descripcion' => $input['descripcion'] ?? '',
            'telefono' => $input['telefono'] ?? '',
            'tipo' => $input['tipo'] ?? 'emergencia'
        ];
        echo json_encode(apiCallConSesion('modulo=emergencias&action=crear', 'POST', $data));
        break;

    case 'editar':
        $id = $input['id'] ?? '';
        $data = [];
        foreach (['nombre', 'descripcion', 'telefono', 'tipo'] as $campo) {
            if (isset($input[$campo])) $data[$campo] = $input[$campo];
        }
        echo json_encode(apiCallConSesion("modulo=emergencias&action=editar&id=$id", 'PUT', $data));
        break;

    case 'eliminar':
        $id = $input['id'] ?? '';
        echo json_encode(apiCallConSesion("modulo=emergencias&action=eliminar&id=$id", 'DELETE'));
        break;

    default:
        http_response_code(400);
        echo json_encode(['success' => false, 'error' => 'Accion no valida']);
        break;
}
