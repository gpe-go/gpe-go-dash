<?php

function validarEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

function validarCamposRequeridos($data, $campos) {
    $faltantes = [];
    foreach ($campos as $campo) {
        if (empty($data[$campo])) {
            $faltantes[] = $campo;
        }
    }
    return $faltantes;
}
