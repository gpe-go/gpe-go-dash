<?php
require_once 'includes/config.php';
require_once 'includes/funciones.php';

// Handle logout
if (isset($_GET['action']) && $_GET['action'] === 'logout') {
    session_destroy();
    header('Location: index.php');
    exit;
}

// Redirect if already logged in
if (isset($_SESSION['token']) && isset($_SESSION['usuario'])) {
    $rol = $_SESSION['usuario']['rol'] ?? '';
    if (in_array($rol, ROLES_PERMITIDOS)) {
        header('Location: dashboard.php');
        exit;
    }
}

$error = '';
if (isset($_GET['error'])) {
    switch ($_GET['error']) {
        case 'sin_permisos':
            $error = 'No tienes permisos para acceder a este panel.';
            break;
        case 'sesion_expirada':
            $error = 'Tu sesion ha expirado. Inicia sesion nuevamente.';
            break;
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar sesion - <?php echo SITE_NAME; ?></title>
    <link rel="stylesheet" href="assets/css/styles.css">
    <link rel="icon" href="assets/img/logo.png">
</head>
<body>
    <div class="login-page">
        <div class="login-card">
            <img src="assets/img/logo.png" alt="GuadalupeGO" class="login-logo">
            <h1 class="login-title">Guadalupe<span style="color: var(--primary);">GO</span></h1>
            <p class="login-subtitle">Panel Administrativo</p>

            <div class="login-error <?php echo $error ? 'show' : ''; ?>" id="login-error">
                <?php echo sanitizar($error); ?>
            </div>

            <!-- Step 1: Email -->
            <div class="login-step active" id="step-email">
                <div class="form-group">
                    <label for="email">Correo electronico</label>
                    <input type="email" id="email" class="form-control" placeholder="tu@email.com" autofocus>
                </div>
                <button class="btn btn-primary" style="width: 100%;" onclick="solicitarCodigo()" id="btn-email">
                    Enviar codigo
                </button>
            </div>

            <!-- Step 2: Code -->
            <div class="login-step" id="step-code">
                <p class="text-secondary mb-3" id="code-message">Te enviamos un codigo a tu correo.</p>
                <div id="dev-code" style="display:none; background: #FEF3C7; color: #92400E; padding: 12px; border-radius: 6px; margin-bottom: 16px; font-size: 13px;">
                    <strong>Modo desarrollo</strong><br>
                    Codigo: <span id="dev-code-value" style="font-size: 24px; font-weight: 700; letter-spacing: 4px;"></span>
                </div>
                <div class="form-group">
                    <label for="codigo">Codigo de verificacion</label>
                    <input type="text" id="codigo" class="form-control" placeholder="000000" maxlength="6" style="text-align: center; font-size: 24px; letter-spacing: 8px;">
                </div>
                <button class="btn btn-primary" style="width: 100%;" onclick="verificarCodigo()" id="btn-code">
                    Verificar
                </button>
                <p class="mt-3"><a href="#" onclick="volverEmail(); return false;" class="text-secondary">Usar otro correo</a></p>
            </div>
        </div>
    </div>

    <script src="assets/js/api.js"></script>
    <script>
        var userEmail = '';

        async function solicitarCodigo() {
            var email = document.getElementById('email').value.trim();
            if (!email) return;

            var btn = document.getElementById('btn-email');
            btn.disabled = true;
            btn.textContent = 'Enviando...';
            hideError();

            var result = await apiCall('inputs/inputs-usuarios.php?action=solicitar_codigo', 'POST', { email: email });

            btn.disabled = false;
            btn.textContent = 'Enviar codigo';

            if (result && result.success) {
                userEmail = email;
                // Show code in dev mode
                var devCode = result.data?.codigo;
                if (devCode) {
                    document.getElementById('dev-code-value').textContent = devCode;
                    document.getElementById('dev-code').style.display = '';
                }
                document.getElementById('step-email').classList.remove('active');
                document.getElementById('step-code').classList.add('active');
                document.getElementById('codigo').focus();
            } else {
                showError(result ? (result.error?.mensaje || result.error || 'Error al enviar codigo') : 'Error de conexion');
            }
        }

        async function verificarCodigo() {
            var codigo = document.getElementById('codigo').value.trim();
            if (!codigo) return;

            var btn = document.getElementById('btn-code');
            btn.disabled = true;
            btn.textContent = 'Verificando...';
            hideError();

            var result = await apiCall('inputs/inputs-usuarios.php?action=verificar_codigo', 'POST', {
                email: userEmail,
                codigo: codigo
            });

            btn.disabled = false;
            btn.textContent = 'Verificar';

            if (result && result.success) {
                window.location.href = result.redirect || 'dashboard.php';
            } else {
                showError(result ? (result.error?.mensaje || result.error || 'Codigo invalido') : 'Error de conexion');
            }
        }

        function volverEmail() {
            document.getElementById('step-code').classList.remove('active');
            document.getElementById('step-email').classList.add('active');
            document.getElementById('codigo').value = '';
            document.getElementById('email').focus();
        }

        function showError(msg) {
            var el = document.getElementById('login-error');
            el.textContent = msg;
            el.classList.add('show');
        }

        function hideError() {
            document.getElementById('login-error').classList.remove('show');
        }

        // Enter key handlers
        document.getElementById('email').addEventListener('keypress', function(e) {
            if (e.key === 'Enter') solicitarCodigo();
        });
        document.getElementById('codigo').addEventListener('keypress', function(e) {
            if (e.key === 'Enter') verificarCodigo();
        });
    </script>
</body>
</html>
