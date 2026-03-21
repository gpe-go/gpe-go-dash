<?php
require_once __DIR__ . '/funciones.php';
require_once __DIR__ . '/config.php';
verificarSesion();
verificarRol();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($pageTitle) ? sanitizar($pageTitle) . ' - ' : ''; ?><?php echo SITE_NAME; ?></title>
    <link rel="stylesheet" href="assets/css/styles.css">
    <link rel="icon" href="assets/img/logo.png">
</head>
<body>
<div class="dashboard-layout">
