# GuadalupeGO Admin Dashboard - Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Build a PHP admin dashboard that connects to the GPE Go API, allowing admins/moderators to manage places, events, reviews, reports, users, photos, and emergency contacts.

**Architecture:** Traditional PHP with reusable includes (header, sidebar, footer). PHP files in `inputs/` act as API proxies (cURL). JavaScript fetch calls inputs for AJAX actions. Session-based auth with JWT stored server-side.

**Tech Stack:** PHP 8+, vanilla JavaScript (ES6+), CSS3, cURL for API calls. No frameworks, no build tools. Runs on XAMPP.

**Spec:** `docs/superpowers/specs/2026-03-21-admin-dashboard-design.md`

**API Base URL:** `http://localhost/gpe_go_api/inputs.php`

**Color Tokens:**
| Token | Value |
|-------|-------|
| Primary | `#F97316` |
| Primary hover | `#E96928` |
| Background | `#F3F4F6` |
| Card | `#FFFFFF` |
| Text primary | `#1E293B` |
| Text secondary | `#6B7280` |
| Success | `#22C55E` |
| Danger | `#EF4444` |
| Warning | `#F59E0B` |
| Info | `#3B82F6` |
| Sidebar active bg | `#FFF7ED` |
| Sidebar active border | `#FDBA74` |
| Sidebar border | `#E5E7EB` |

---

## File Map

| File | Responsibility |
|------|---------------|
| `includes/config.php` | API base URL, constants, session start |
| `funciones/index.php` | Includes all function files |
| `funciones/funciones-api.php` | cURL wrapper: `apiCall($endpoint, $method, $data, $token)` |
| `funciones/funciones-auth.php` | `verificarSesion()`, `verificarRol()`, `cerrarSesion()` |
| `funciones/funciones-util.php` | `sanitizar()`, `formatearFecha()`, `renderPaginacion()` |
| `funciones/funciones-validacion.php` | `validarEmail()`, `validarCamposRequeridos()` |
| `includes/funciones.php` | Bridge: requires `funciones/index.php` |
| `includes/header.php` | HTML head, CSS link, session check |
| `includes/sidebar.php` | Collapsible sidebar with icons + text |
| `includes/footer.php` | JS includes, toast container, closing tags |
| `assets/css/styles.css` | All dashboard styles |
| `assets/js/app.js` | Sidebar toggle, `showToast()`, `confirmAction()` |
| `assets/js/api.js` | `apiCall()` fetch wrapper for AJAX |
| `index.php` | Login page (2FA flow) |
| `inputs/inputs-usuarios.php` | Auth proxy: solicitar_codigo, verificar_codigo, listar, cambiar_rol |
| `dashboard.php` | Overview with counters + recent tables |
| `inputs/inputs-lugares.php` | Proxy: listar_todos, listar_pendientes, listar_rechazados, aprobar, rechazar, editar, eliminar |
| `lugares.php` | Places management with tabs |
| `inputs/inputs-eventos.php` | Proxy: listar, crear, editar, eliminar |
| `eventos.php` | Events management |
| `inputs/inputs-categorias.php` | Proxy: listar, crear, editar, eliminar |
| `categorias.php` | Categories CRUD |
| `inputs/inputs-resenas.php` | Proxy: listar_todas, eliminar |
| `resenas.php` | Review moderation |
| `inputs/inputs-reportes.php` | Proxy: listar, revisar |
| `reportes.php` | Reports management |
| `usuarios.php` | User management |
| `inputs/inputs-fotos.php` | Proxy: listar, subir, eliminar (3 modules) |
| `fotos.php` | Photo management |
| `inputs/inputs-emergencias.php` | Proxy: listar, crear, editar, eliminar |
| `emergencias.php` | Emergency contacts CRUD |
| `inputs/index.php` | Router/dispatcher |

---

## Task 1: Foundation - Config, Functions, and Includes

**Files:**
- Create: `includes/config.php`
- Create: `funciones/index.php`
- Create: `funciones/funciones-api.php`
- Create: `funciones/funciones-auth.php`
- Create: `funciones/funciones-util.php`
- Create: `funciones/funciones-validacion.php`
- Create: `includes/funciones.php`

- [ ] **Step 1: Create `includes/config.php`**

```php
<?php
session_start();

define('API_BASE_URL', 'http://localhost/gpe_go_api/inputs.php');
define('SITE_NAME', 'GuadalupeGO Admin');
define('ROLES_PERMITIDOS', ['admin', 'moderador']);
```

- [ ] **Step 2: Create `funciones/funciones-api.php`**

cURL wrapper function. Handles GET, POST, PUT, DELETE. Sends JWT as Bearer token. Returns decoded JSON.

```php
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
    $decoded['http_code'] = $httpCode;
    return $decoded;
}

function apiCallConSesion($endpoint, $method = 'GET', $data = null) {
    $token = $_SESSION['token'] ?? null;
    return apiCall($endpoint, $method, $data, $token);
}
```

- [ ] **Step 3: Create `funciones/funciones-auth.php`**

```php
<?php

function verificarSesion() {
    if (!isset($_SESSION['token']) || !isset($_SESSION['usuario'])) {
        header('Location: index.php');
        exit;
    }
}

function verificarRol() {
    $rol = $_SESSION['usuario']['rol'] ?? '';
    if (!in_array($rol, ROLES_PERMITIDOS)) {
        session_destroy();
        header('Location: index.php?error=sin_permisos');
        exit;
    }
}

function cerrarSesion() {
    session_destroy();
    header('Location: index.php');
    exit;
}

function esAdmin() {
    return ($_SESSION['usuario']['rol'] ?? '') === 'admin';
}
```

- [ ] **Step 4: Create `funciones/funciones-util.php`**

```php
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
```

- [ ] **Step 5: Create `funciones/funciones-validacion.php`**

```php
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
```

- [ ] **Step 6: Create `funciones/index.php`**

```php
<?php
require_once __DIR__ . '/funciones-api.php';
require_once __DIR__ . '/funciones-auth.php';
require_once __DIR__ . '/funciones-util.php';
require_once __DIR__ . '/funciones-validacion.php';
```

- [ ] **Step 7: Create `includes/funciones.php`**

```php
<?php
require_once __DIR__ . '/../funciones/index.php';
```

- [ ] **Step 8: Commit**

```bash
git add includes/ funciones/
git commit -m "feat: add foundation - config, functions, and includes"
```

---

## Task 2: CSS Styles

**Files:**
- Create: `assets/css/styles.css`

- [ ] **Step 1: Create full stylesheet**

The stylesheet must include all of these sections (write them all in one file):

1. **CSS variables** - All color tokens from the spec as custom properties on `:root`
2. **Reset/base** - Box-sizing, body font (system-ui), background `#F3F4F6`, color `#1E293B`
3. **Layout** - `.dashboard-layout` as flex container. `.sidebar` at 56px collapsed, 220px expanded. `.main-content` flex: 1 with padding 24px
4. **Sidebar styles** - White background, right border `#E5E7EB`. `.sidebar-item` with icon + text. `.sidebar-item.active` with `#FFF7ED` bg and `#FDBA74` left border. Logo area at top. Collapse/expand transition (0.3s). When collapsed, text hidden with `overflow: hidden` and `white-space: nowrap`
5. **Login page** - Centered card, max-width 400px, white bg, rounded corners, shadow
6. **Cards/stats** - `.stats-grid` as CSS grid (4 columns, responsive). `.stat-card` white bg, rounded, shadow, with large number and small label
7. **Tables** - `.data-table` full width, white bg, rounded container. Header row `#F9FAFB`. Rows with bottom border. Hover state. Responsive
8. **Badges** - `.badge` inline pill. Variants: `-success` (green), `-danger` (red), `-warning` (amber), `-info` (blue), `-secondary` (gray)
9. **Buttons** - `.btn` base. `.btn-primary` (orange), `.btn-success` (green), `.btn-danger` (red), `.btn-secondary` (gray). `.btn-sm` small variant. Hover darkens. `.btn-icon` for icon-only buttons
10. **Modals** - `.modal-overlay` fixed fullscreen dark bg. `.modal` centered white card, max-width 600px, max-height 80vh with overflow scroll
11. **Forms** - `.form-group` with label + input. Input with border, rounded, focus ring orange. `.form-row` for inline fields
12. **Tabs** - `.tabs` as flex row. `.tab` with bottom border on active (orange). Pointer cursor
13. **Toast notifications** - `.toast-container` fixed bottom-right. `.toast` with slide-in animation, auto-hide. Variants for success/error/warning
14. **Pagination** - `.pagination` as flex row. `.page-link` styled, active state orange
15. **Photo grid** - `.photo-grid` CSS grid 4 columns. `.photo-card` with thumbnail, overlay delete button on hover
16. **Lightbox** - `.lightbox` fullscreen overlay with centered image, close button
17. **Utilities** - `.text-center`, `.text-right`, `.mt-1` through `.mt-4`, `.mb-1` through `.mb-4`, `.flex`, `.flex-between`, `.gap-1` through `.gap-3`
18. **Responsive** - At 768px: sidebar always collapsed, stats grid 2 columns, photo grid 2 columns. At 480px: stats grid 1 column

- [ ] **Step 2: Commit**

```bash
git add assets/css/styles.css
git commit -m "feat: add complete dashboard stylesheet"
```

---

## Task 3: JavaScript Core (app.js and api.js)

**Files:**
- Create: `assets/js/app.js`
- Create: `assets/js/api.js`

- [ ] **Step 1: Create `assets/js/api.js`**

Fetch wrapper for AJAX calls to the `inputs/` PHP files.

```javascript
async function apiCall(url, method = 'GET', data = null) {
    const options = {
        method: method,
        headers: { 'Content-Type': 'application/json' }
    };

    if (data && ['POST', 'PUT'].includes(method)) {
        options.body = JSON.stringify(data);
    }

    const response = await fetch(url, options);
    const result = await response.json();

    if (response.status === 401) {
        window.location.href = 'index.php?error=sesion_expirada';
        return;
    }

    return result;
}
```

- [ ] **Step 2: Create `assets/js/app.js`**

Sidebar toggle, toast notifications, confirm dialog.

```javascript
// Sidebar toggle
function toggleSidebar() {
    const sidebar = document.querySelector('.sidebar');
    sidebar.classList.toggle('collapsed');
    localStorage.setItem('sidebar-collapsed', sidebar.classList.contains('collapsed'));
}

// Restore sidebar state on load
document.addEventListener('DOMContentLoaded', function() {
    const sidebar = document.querySelector('.sidebar');
    if (sidebar && localStorage.getItem('sidebar-collapsed') === 'true') {
        sidebar.classList.add('collapsed');
    }
});

// Toast notifications
function showToast(message, type = 'success') {
    const container = document.getElementById('toast-container');
    if (!container) return;

    const toast = document.createElement('div');
    toast.className = 'toast toast-' + type;
    toast.textContent = message;
    container.appendChild(toast);

    setTimeout(() => toast.classList.add('show'), 10);
    setTimeout(() => {
        toast.classList.remove('show');
        setTimeout(() => toast.remove(), 300);
    }, 3000);
}

// Confirm action dialog
function confirmAction(message, callback) {
    if (confirm(message)) {
        callback();
    }
}

// Close modal
function closeModal(modalId) {
    const modal = document.getElementById(modalId);
    if (modal) modal.style.display = 'none';
}

function openModal(modalId) {
    const modal = document.getElementById(modalId);
    if (modal) modal.style.display = 'flex';
}
```

- [ ] **Step 3: Commit**

```bash
git add assets/js/
git commit -m "feat: add JavaScript core - api wrapper and app utilities"
```

---

## Task 4: Layout Shell (Header, Sidebar, Footer)

**Files:**
- Create: `includes/header.php`
- Create: `includes/sidebar.php`
- Create: `includes/footer.php`
- Copy: Logo image to `assets/img/logo.png`

- [ ] **Step 1: Copy logo from the app**

```bash
cp /Applications/XAMPP/xamppfiles/htdocs/gpe-go-app/assets/images/icon.png /Applications/XAMPP/xamppfiles/htdocs/gpe-go-dash/assets/img/logo.png
```

- [ ] **Step 2: Create `includes/header.php`**

Full HTML head with meta tags, CSS link, and opening body/layout tags. Receives `$pageTitle` variable.

```php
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
```

- [ ] **Step 3: Create `includes/sidebar.php`**

Collapsible sidebar with all navigation items. Uses `$currentPage` variable to set active state. Each item has an SVG icon (use simple inline SVGs or HTML entities) and text label. Include badge counters next to "Lugares" and "Reportes" items (populated via JS on page load by fetching pending counts).

Navigation items:
1. Dashboard (home icon)
2. Lugares (map pin icon)
3. Eventos (calendar icon)
4. Categorias (tag icon)
5. Resenas (star icon)
6. Reportes (flag icon)
7. Usuarios (users icon)
8. Fotos (image icon)
9. Emergencias (phone icon)

Bottom section: user name + logout button.

The sidebar uses class `.collapsed` when collapsed (56px, icons only) and expands to 220px when toggled.

```php
<aside class="sidebar" id="sidebar">
    <div class="sidebar-header">
        <img src="assets/img/logo.png" alt="GuadalupeGO" class="sidebar-logo">
        <span class="sidebar-brand">GuadalupeGO</span>
    </div>
    <button class="sidebar-toggle" onclick="toggleSidebar()" title="Toggle menu">&#9776;</button>
    <nav class="sidebar-nav">
        <!-- Each item follows this pattern: -->
        <a href="dashboard.php" class="sidebar-item <?php echo ($currentPage ?? '') === 'dashboard' ? 'active' : ''; ?>">
            <span class="sidebar-icon"><!-- inline SVG icon --></span>
            <span class="sidebar-text">Dashboard</span>
        </a>
        <!-- ... repeat for all 9 sections ... -->
    </nav>
    <div class="sidebar-footer">
        <div class="sidebar-user">
            <span class="sidebar-icon"><!-- user icon --></span>
            <span class="sidebar-text"><?php echo sanitizar($_SESSION['usuario']['nombre'] ?? ''); ?></span>
        </div>
        <a href="index.php?action=logout" class="sidebar-item">
            <span class="sidebar-icon"><!-- logout icon --></span>
            <span class="sidebar-text">Cerrar sesion</span>
        </a>
    </div>
</aside>
```

- [ ] **Step 4: Create `includes/footer.php`**

```php
    </div><!-- end .main-content -->
</div><!-- end .dashboard-layout -->

<div id="toast-container" class="toast-container"></div>

<script src="assets/js/api.js"></script>
<script src="assets/js/app.js"></script>
</body>
</html>
```

- [ ] **Step 5: Commit**

```bash
git add includes/header.php includes/sidebar.php includes/footer.php assets/img/
git commit -m "feat: add layout shell - header, sidebar, footer with logo"
```

---

## Task 5: Login Page + Auth Input

**Files:**
- Create: `index.php`
- Create: `inputs/inputs-usuarios.php`
- Create: `inputs/index.php`

- [ ] **Step 1: Create `inputs/index.php`**

Simple dispatcher that returns 403 if accessed directly without valid params.

```php
<?php
http_response_code(403);
echo json_encode(['success' => false, 'error' => 'Acceso no permitido']);
```

- [ ] **Step 2: Create `inputs/inputs-usuarios.php`**

Handles actions: `solicitar_codigo`, `verificar_codigo`, `listar`, `cambiar_rol`. For auth actions, starts session and stores JWT. Returns JSON for all actions.

Key logic for `verificar_codigo`:
- Call API to verify code
- If success, check `data.usuario.rol`
- If rol is in ROLES_PERMITIDOS, save token and user to `$_SESSION`, return success with redirect URL
- If not, return error "Sin permisos"

For `listar` and `cambiar_rol`: require active session, proxy to API with JWT.

- [ ] **Step 3: Create `index.php`**

Login page with:
- Does NOT include header.php/sidebar.php (standalone page)
- Includes config.php and funciones.php
- If user already logged in (session exists with valid role), redirect to dashboard.php
- If `?action=logout`, destroy session
- If `?error=sin_permisos`, show error message
- HTML: centered card with logo, two-step form (email then code)
- JS inline at bottom: handles form submission via fetch to `inputs/inputs-usuarios.php`
- Step 1: POST with `action=solicitar_codigo` and email → show code input
- Step 2: POST with `action=verificar_codigo`, email and code → redirect on success or show error

- [ ] **Step 4: Verify login works**

Open `http://localhost/gpe-go-dash/` in browser. Verify:
- Login page loads with logo and email field
- Submitting email calls the API (check browser network tab)
- After code entry, redirects to dashboard (or shows error for invalid role)

- [ ] **Step 5: Commit**

```bash
git add index.php inputs/
git commit -m "feat: add login page with 2FA authentication"
```

---

## Task 6: Dashboard Page

**Files:**
- Create: `dashboard.php`
- Create: `inputs/inputs-lugares.php` (partial - listar_pendientes for dashboard)
- Create: `inputs/inputs-reportes.php` (partial - listar for dashboard)

- [ ] **Step 1: Create `inputs/inputs-lugares.php`**

Handles all lugar actions: `listar_todos`, `listar_pendientes`, `listar_rechazados`, `listar` (aprobados), `aprobar`, `rechazar`, `editar`, `eliminar`, `ver`.

Each action:
1. Reads `action` from POST/GET
2. Requires session via `funciones-auth.php`
3. Proxies to API via `apiCallConSesion()`
4. Returns JSON response

- [ ] **Step 2: Create `inputs/inputs-reportes.php`**

Handles: `listar`, `revisar`. Same pattern as above.

- [ ] **Step 3: Create `dashboard.php`**

```php
<?php
$currentPage = 'dashboard';
$pageTitle = 'Dashboard';
require_once 'includes/header.php';
?>
<div class="main-content">
    <h1>Dashboard</h1>

    <div class="stats-grid" id="stats-grid">
        <!-- 4 stat cards loaded via JS -->
    </div>

    <div class="card mt-3">
        <h2>Lugares pendientes de aprobacion</h2>
        <table class="data-table" id="tabla-pendientes">
            <thead>
                <tr>
                    <th>Nombre</th>
                    <th>Categoria</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody><!-- loaded via JS --></tbody>
        </table>
    </div>

    <div class="card mt-3">
        <h2>Reportes recientes</h2>
        <table class="data-table" id="tabla-reportes">
            <thead>
                <tr>
                    <th>Tipo</th>
                    <th>Motivo</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody><!-- loaded via JS --></tbody>
        </table>
    </div>
</div>
```

Include a `<script>` block at the bottom (before footer include) that:
1. On DOMContentLoaded, fetches all 4 data sources: `inputs/inputs-lugares.php?action=listar_pendientes&por_pagina=5`, `inputs/inputs-reportes.php?action=listar&estado=pendiente&por_pagina=5`, `inputs/inputs-eventos.php?action=listar&por_pagina=1` (for total count), `inputs/inputs-usuarios.php?action=listar&por_pagina=1` (for total count)
2. Renders all 4 stat cards with counts from each response's `total` field
3. Renders table rows with approve/reject buttons for lugares
4. Renders table rows with review button for reportes
5. Attach click handlers for approve/reject that call the API and show toast

- [ ] **Step 4: Verify dashboard loads**

Open `http://localhost/gpe-go-dash/dashboard.php` (after logging in). Verify stat cards and tables render.

- [ ] **Step 5: Commit**

```bash
git add dashboard.php inputs/inputs-lugares.php inputs/inputs-reportes.php
git commit -m "feat: add dashboard with stats and recent pending items"
```

---

## Task 7: Lugares Page

**Files:**
- Create: `lugares.php`

- [ ] **Step 1: Create `lugares.php`**

Page structure:
- Tabs row: Todos | Pendientes | Aprobados | Rechazados (each tab sets a JS variable for which API action to call)
- Search input
- Data table: Nombre, Categoria, Estado (badge), Usuario, Acciones
- Pagination
- Detail modal: shows full info + photos of a place

JS logic:
- `cargarLugares(tab, pagina, busqueda)` - calls appropriate input action based on tab, renders table
- Tab click handlers switch active tab and reload
- Search input debounced (300ms), reloads with search param
- Action buttons: Aprobar → `inputs/inputs-lugares.php` POST action=aprobar, Rechazar → action=rechazar, Eliminar → with confirmAction()
- "Ver detalle" opens modal, loads full detail via action=ver and photos

- [ ] **Step 2: Verify all tabs and actions work**

Test each tab loads correct data. Test approve/reject updates the row. Test search filters. Test pagination. Test detail modal.

- [ ] **Step 3: Commit**

```bash
git add lugares.php
git commit -m "feat: add lugares management page with tabs and actions"
```

---

## Task 8: Eventos Page

**Files:**
- Create: `eventos.php`
- Create: `inputs/inputs-eventos.php`

- [ ] **Step 1: Create `inputs/inputs-eventos.php`**

Handles: `listar`, `ver`, `crear`, `editar`, `eliminar`. For `crear` and `editar`, reads JSON body and proxies to API. For `listar`, passes query params (tipo, pagina, por_pagina, busqueda).

- [ ] **Step 2: Create `eventos.php`**

Page structure:
- Tabs: Todos | Eventos | Noticias
- "Crear evento" button (top right)
- Data table: Titulo, Tipo (badge), Fecha inicio, Fecha fin, Lugar, Acciones
- Acciones: Editar | Eliminar | Ver detalle
- Create/Edit modal with form: titulo, descripcion, fecha_inicio, fecha_fin, tipo (select: evento/noticia), id_lugar (select populated from lugares aprobados)
- Pagination

JS logic:
- `cargarEventos(tipo, pagina)` fetches and renders
- Create button opens empty modal form
- Edit button opens modal pre-filled with event data (fetched via action=ver)
- Form submit: POST to inputs-eventos.php with action=crear or action=editar
- Delete with confirmAction()
- On create/edit success: close modal, reload table, show toast
- Load lugares dropdown via `inputs/inputs-lugares.php?action=listar` on modal open

- [ ] **Step 3: Verify create, edit, delete, and filtering work**

- [ ] **Step 4: Commit**

```bash
git add eventos.php inputs/inputs-eventos.php
git commit -m "feat: add eventos management page with CRUD"
```

---

## Task 9: Categorias Page

**Files:**
- Create: `categorias.php`
- Create: `inputs/inputs-categorias.php`

- [ ] **Step 1: Create `inputs/inputs-categorias.php`**

Handles: `listar`, `crear`, `editar`, `eliminar`.

- [ ] **Step 2: Create `categorias.php`**

Simple page:
- "Crear categoria" button
- Data table: Nombre, Descripcion, Acciones (Editar | Eliminar)
- Modal with form: nombre, descripcion
- No pagination needed (categories are typically few)

JS: same pattern as eventos. CRUD via modal form.

- [ ] **Step 3: Verify CRUD works**

- [ ] **Step 4: Commit**

```bash
git add categorias.php inputs/inputs-categorias.php
git commit -m "feat: add categorias CRUD page"
```

---

## Task 10: Resenas Page

**Files:**
- Create: `resenas.php`
- Create: `inputs/inputs-resenas.php`

- [ ] **Step 1: Create `inputs/inputs-resenas.php`**

Handles: `listar_todas`, `eliminar`. For `listar_todas`, passes optional `id_lugar` filter and pagination params.

- [ ] **Step 2: Create `resenas.php`**

Page structure:
- Filter dropdown: select lugar (loaded from inputs-lugares, "Todos" as default)
- Data table: Lugar, Usuario, Comentario (truncated), Calificacion (render as stars ★), Acciones
- Action: Eliminar (with confirmAction)
- Click on row: expand to show full comment text + photos (fetched via fotos_resenas)
- Pagination

Calificacion rendering: loop 1-5, filled star (★) for each point, empty (☆) for remainder.

- [ ] **Step 3: Verify filtering by lugar works, delete works**

- [ ] **Step 4: Commit**

```bash
git add resenas.php inputs/inputs-resenas.php
git commit -m "feat: add resenas moderation page"
```

---

## Task 11: Reportes Page

**Files:**
- Create: `reportes.php`

Note: `inputs/inputs-reportes.php` was already created in Task 6.

- [ ] **Step 1: Create `reportes.php`**

Page structure:
- Tabs: Pendientes | Revisados | Descartados
- Data table: Tipo entidad, ID entidad, Motivo, Reportado por, Estado (badge), Acciones
- Actions (only on pendientes tab): Marcar revisado | Descartar
- Both actions call `inputs/inputs-reportes.php` with action=revisar and estado=revisado or estado=descartado
- Click on a report row opens a detail view showing the reported content (photo, review, etc.) based on `tipo_entidad` and `id_entidad`
- Pagination

- [ ] **Step 2: Verify tab switching and actions work**

- [ ] **Step 3: Commit**

```bash
git add reportes.php
git commit -m "feat: add reportes management page"
```

---

## Task 12: Usuarios Page

**Files:**
- Create: `usuarios.php`

Note: `inputs/inputs-usuarios.php` was already created in Task 5 with listar and cambiar_rol support.

- [ ] **Step 1: Create `usuarios.php`**

Page structure:
- Data table: Nombre, Email, Rol (badge with color per role), Acciones
- Action: Cambiar rol - inline `<select>` dropdown with options (publico, comercio, moderador, admin). On change, calls `inputs/inputs-usuarios.php` with action=cambiar_rol, id, and new rol
- Pagination
- Show toast on role change success

- [ ] **Step 2: Verify listing and role change work**

- [ ] **Step 3: Commit**

```bash
git add usuarios.php
git commit -m "feat: add usuarios management page"
```

---

## Task 13: Fotos Page

**Files:**
- Create: `fotos.php`
- Create: `inputs/inputs-fotos.php`

- [ ] **Step 1: Create `inputs/inputs-fotos.php`**

Handles three API modules based on a `tipo` parameter:
- `tipo=lugares` → `modulo=fotos_lugares`
- `tipo=eventos` → `modulo=fotos_eventos`
- `tipo=resenas` → `modulo=fotos_resenas`

Actions: `listar` (requires id_lugar/id_evento/id_resena), `subir` (receives base64 image in JSON body), `eliminar`.

For listing, the page will need to first load the parent entities, then load their photos.

- [ ] **Step 2: Create `fotos.php`**

Page structure:
- Filter tabs: Lugares | Eventos | Resenas
- Secondary dropdown: select specific lugar/evento/resena to view its photos
- Photo grid: thumbnails in CSS grid (4 columns)
- Each photo card has delete button (X) overlay on hover
- Click photo: open lightbox modal with full-size image
- Delete with confirmAction

JS logic:
- On tab switch, load parent entities for the dropdown (e.g., load all aprobados lugares for the "Lugares" tab)
- On dropdown select, fetch photos for that entity
- Render grid with photos from API response (urls from S3)

- [ ] **Step 3: Verify photo grid loads, lightbox works, delete works**

- [ ] **Step 4: Commit**

```bash
git add fotos.php inputs/inputs-fotos.php
git commit -m "feat: add fotos management page with grid and lightbox"
```

---

## Task 14: Emergencias Page

**Files:**
- Create: `emergencias.php`
- Create: `inputs/inputs-emergencias.php`

- [ ] **Step 1: Create `inputs/inputs-emergencias.php`**

Handles: `listar`, `crear`, `editar`, `eliminar`. Standard proxy pattern.

- [ ] **Step 2: Create `emergencias.php`**

Page structure:
- "Agregar contacto" button
- Data table: Nombre, Descripcion, Telefono, Acciones (Editar | Eliminar)
- Modal form: nombre, descripcion, telefono
- Same CRUD pattern as categorias

- [ ] **Step 3: Verify CRUD works**

- [ ] **Step 4: Commit**

```bash
git add emergencias.php inputs/inputs-emergencias.php
git commit -m "feat: add emergencias CRUD page"
```

---

## Task 15: Final Polish and .gitignore

**Files:**
- Create: `.gitignore`

- [ ] **Step 1: Create `.gitignore`**

```
.superpowers/
.DS_Store
*.log
```

- [ ] **Step 2: Review all pages manually**

Open each page in the browser and verify:
- Sidebar navigation works and highlights active page
- Sidebar collapses/expands and remembers state
- All CRUD operations work
- Toast notifications appear
- Modals open/close
- Pagination works where applicable
- Login/logout flow works
- Unauthorized users are redirected

- [ ] **Step 3: Commit**

```bash
git add .gitignore
git commit -m "chore: add .gitignore and final polish"
```
