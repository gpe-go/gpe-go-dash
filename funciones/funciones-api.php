<?php

function apiCall($endpoint, $method = 'GET', $data = null, $token = null) {
    $url = API_BASE_URL . '?' . $endpoint;

    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_CUSTOMREQUEST, $method);

    $headers = ['Content-Type: application/json'];
    if ($token) {
        $headers[] = 'Authorization: Bearer ' . $token;
    }
    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);

    if ($data && in_array($method, ['POST', 'PUT'])) {
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
    }

    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    $decoded = json_decode($response, true);
    if (!is_array($decoded)) {
        $decoded = ['success' => false, 'error' => 'Respuesta invalida del servidor'];
    }
    $decoded['http_code'] = $httpCode;
    return $decoded;
}

function apiCallConSesion($endpoint, $method = 'GET', $data = null) {
    $token = $_SESSION['token'] ?? null;
    return apiCall($endpoint, $method, $data, $token);
}
