<?php
session_start();
header('Content-Type: application/json');

require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/funciones.php';
verificarSesion();
verificarRol();

$action = $_GET['action'] ?? $_POST['action'] ?? '';
$tipo = $_GET['tipo'] ?? $_POST['tipo'] ?? '';
$input = json_decode(file_get_contents('php://input'), true) ?? [];

// Map tipo to API modulo
$modulos = [
    'lugares' => 'fotos_lugares',
    'eventos' => 'fotos_eventos',
    'resenas' => 'fotos_resenas'
];

$modulo = $modulos[$tipo] ?? '';

switch ($action) {
    case 'listar':
        if (!$modulo) {
            echo json_encode(['success' => false, 'error' => 'Tipo no valido']);
            exit;
        }
        $idParam = '';
        if ($tipo === 'lugares') $idParam = 'id_lugar=' . ($_GET['id_entidad'] ?? '');
        elseif ($tipo === 'eventos') $idParam = 'id_evento=' . ($_GET['id_entidad'] ?? '');
        elseif ($tipo === 'resenas') $idParam = 'id_resena=' . ($_GET['id_entidad'] ?? '');

        echo json_encode(apiCallConSesion("modulo=$modulo&action=listar&$idParam"));
        break;

    case 'subir':
        $tipoInput = $input['tipo'] ?? $tipo;
        $moduloInput = $modulos[$tipoInput] ?? '';
        if (!$moduloInput) {
            echo json_encode(['success' => false, 'error' => 'Tipo no valido']);
            exit;
        }
        $data = [
            'imagen' => $input['imagen'] ?? '',
            'orden' => $input['orden'] ?? 0
        ];
        if ($tipoInput === 'lugares') $data['id_lugar'] = $input['id_entidad'] ?? '';
        elseif ($tipoInput === 'eventos') $data['id_evento'] = $input['id_entidad'] ?? '';
        elseif ($tipoInput === 'resenas') $data['id_resena'] = $input['id_entidad'] ?? '';

        echo json_encode(apiCallConSesion("modulo=$moduloInput&action=subir", 'POST', $data));
        break;

    case 'eliminar':
        $tipoInput = $input['tipo'] ?? $tipo;
        $moduloInput = $modulos[$tipoInput] ?? '';
        if (!$moduloInput) {
            echo json_encode(['success' => false, 'error' => 'Tipo no valido']);
            exit;
        }
        $id = $input['id'] ?? '';
        echo json_encode(apiCallConSesion("modulo=$moduloInput&action=eliminar&id=$id", 'DELETE'));
        break;

    default:
        http_response_code(400);
        echo json_encode(['success' => false, 'error' => 'Accion no valida']);
        break;
}
