<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

define('API_BASE_URL', 'http://localhost/gpe_go_api/inputs.php');
define('SITE_NAME', 'GuadalupeGO Admin');
define('ROLES_PERMITIDOS', ['admin', 'moderador']);
