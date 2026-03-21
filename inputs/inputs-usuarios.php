<?php
session_start();
header('Content-Type: application/json');

require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/funciones.php';

$action = $_GET['action'] ?? $_POST['action'] ?? '';
$input = json_decode(file_get_contents('php://input'), true) ?? [];

switch ($action) {
    case 'solicitar_codigo':
        $email = $input['email'] ?? '';
        if (!validarEmail($email)) {
            echo json_encode(['success' => false, 'error' => 'Email invalido']);
            exit;
        }
        $result = apiCall('modulo=usuarios&action=solicitar_codigo', 'POST', ['email' => $email]);
        echo json_encode($result);
        break;

    case 'verificar_codigo':
        $email = $input['email'] ?? '';
        $codigo = $input['codigo'] ?? '';
        $result = apiCall('modulo=usuarios&action=verificar_codigo', 'POST', [
            'email' => $email,
            'codigo' => $codigo
        ]);

        if ($result['success'] ?? false) {
            $usuario = $result['data']['usuario'] ?? [];
            $rol = $usuario['rol'] ?? '';

            if (in_array($rol, ROLES_PERMITIDOS)) {
                $_SESSION['token'] = $result['data']['token'];
                $_SESSION['usuario'] = $usuario;
                echo json_encode([
                    'success' => true,
                    'redirect' => 'dashboard.php',
                    'data' => ['usuario' => $usuario]
                ]);
            } else {
                echo json_encode([
                    'success' => false,
                    'error' => 'No tienes permisos para acceder a este panel'
                ]);
            }
        } else {
            echo json_encode($result);
        }
        break;

    case 'listar':
        verificarSesion();
        verificarRol();
        $pagina = $_GET['pagina'] ?? 1;
        $por_pagina = $_GET['por_pagina'] ?? 10;
        $result = apiCallConSesion("modulo=usuarios&action=listar&pagina=$pagina&por_pagina=$por_pagina");
        echo json_encode($result);
        break;

    case 'cambiar_rol':
        verificarSesion();
        verificarRol();
        $id = $input['id'] ?? '';
        $rol = $input['rol'] ?? '';
        $result = apiCallConSesion("modulo=usuarios&action=cambiar_rol&id=$id", 'PUT', ['rol' => $rol]);
        echo json_encode($result);
        break;

    default:
        http_response_code(400);
        echo json_encode(['success' => false, 'error' => 'Accion no valida']);
        break;
}
