<?php

function sanitizar($valor) {
    return htmlspecialchars(trim($valor), ENT_QUOTES, 'UTF-8');
}

function formatearFecha($fecha) {
    if (!$fecha) return '-';
    $dt = new DateTime($fecha);
    return $dt->format('d/m/Y');
}

function truncar($texto, $longitud = 50) {
    if (strlen($texto) <= $longitud) return $texto;
    return substr($texto, 0, $longitud) . '...';
}

function renderBadge($texto, $tipo = 'default') {
    $colores = [
        'aprobado' => 'badge-success',
        'pendiente' => 'badge-warning',
        'rechazado' => 'badge-danger',
        'revisado' => 'badge-success',
        'descartado' => 'badge-secondary',
        'evento' => 'badge-info',
        'noticia' => 'badge-warning',
        'admin' => 'badge-danger',
        'moderador' => 'badge-warning',
        'comercio' => 'badge-info',
        'publico' => 'badge-secondary',
    ];
    $clase = $colores[$tipo] ?? 'badge-secondary';
    return '<span class="badge ' . $clase . '">' . sanitizar($texto) . '</span>';
}
