<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

define('API_BASE_URL', 'https://go.guadalupe.gob.mx/api/');
define('SITE_NAME', 'GuadalupeGO Admin');
define('ROLES_PERMITIDOS', ['admin', 'moderador']);
