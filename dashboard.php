<?php
$currentPage = 'dashboard';
$pageTitle = 'Dashboard';
require_once 'includes/header.php';
require_once 'includes/sidebar.php';
?>
<div class="main-content">
    <h1>Dashboard</h1>

    <div class="stats-grid" id="stats-grid">
        <a href="lugares.php" class="stat-card">
            <div class="stat-label">Lugares pendientes</div>
            <div class="stat-number orange" id="stat-pendientes">-</div>
        </a>
        <a href="reportes.php" class="stat-card">
            <div class="stat-label">Reportes pendientes</div>
            <div class="stat-number red" id="stat-reportes">-</div>
        </a>
        <a href="eventos.php" class="stat-card">
            <div class="stat-label">Eventos activos</div>
            <div class="stat-number blue" id="stat-eventos">-</div>
        </a>
        <a href="usuarios.php" class="stat-card">
            <div class="stat-label">Total usuarios</div>
            <div class="stat-number dark" id="stat-usuarios">-</div>
        </a>
    </div>

    <div class="card mt-3">
        <h2>Lugares pendientes de aprobacion</h2>
        <table class="data-table">
            <thead>
                <tr>
                    <th>Nombre</th>
                    <th>Categoria</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody id="tabla-pendientes"></tbody>
        </table>
        <div class="empty-state" id="empty-pendientes" style="display:none;">
            <p>No hay lugares pendientes de aprobacion.</p>
        </div>
    </div>

    <div class="card mt-3">
        <h2>Reportes recientes</h2>
        <table class="data-table">
            <thead>
                <tr>
                    <th>Tipo</th>
                    <th>Motivo</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody id="tabla-reportes"></tbody>
        </table>
        <div class="empty-state" id="empty-reportes" style="display:none;">
            <p>No hay reportes pendientes.</p>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    cargarDashboard();
});

async function cargarDashboard() {
    var [pendientes, reportes, eventos, usuarios] = await Promise.all([
        apiCall('inputs/inputs-lugares.php?action=listar_pendientes&por_pagina=5'),
        apiCall('inputs/inputs-reportes.php?action=listar&estado=pendiente&por_pagina=5'),
        apiCall('inputs/inputs-eventos.php?action=listar&por_pagina=1'),
        apiCall('inputs/inputs-usuarios.php?action=listar&por_pagina=1')
    ]);

    // Stats
    document.getElementById('stat-pendientes').textContent = pendientes?.data?.total ?? 0;
    document.getElementById('stat-reportes').textContent = reportes?.data?.total ?? 0;
    document.getElementById('stat-eventos').textContent = eventos?.data?.total ?? 0;
    document.getElementById('stat-usuarios').textContent = usuarios?.data?.total ?? 0;

    // Update sidebar badges
    var badgeLugares = document.getElementById('badge-lugares');
    var badgeReportes = document.getElementById('badge-reportes');
    var pendCount = pendientes?.data?.total ?? 0;
    var repCount = reportes?.data?.total ?? 0;
    if (pendCount > 0 && badgeLugares) { badgeLugares.textContent = pendCount; badgeLugares.style.display = ''; }
    if (repCount > 0 && badgeReportes) { badgeReportes.textContent = repCount; badgeReportes.style.display = ''; }

    // Tabla pendientes
    var tbody = document.getElementById('tabla-pendientes');
    var lugares = pendientes?.data?.lugares ?? [];
    if (lugares.length === 0) {
        document.getElementById('empty-pendientes').style.display = '';
        tbody.parentElement.style.display = 'none';
    } else {
        tbody.innerHTML = lugares.map(function(l) {
            return '<tr>' +
                '<td>' + escapeHtml(l.nombre) + '</td>' +
                '<td>' + escapeHtml(l.categoria_nombre || '-') + '</td>' +
                '<td class="actions">' +
                    '<button class="btn btn-success btn-sm" onclick="accionLugar(' + l.id + ', \'aprobar\')">Aprobar</button>' +
                    '<button class="btn btn-danger btn-sm" onclick="accionLugar(' + l.id + ', \'rechazar\')">Rechazar</button>' +
                '</td></tr>';
        }).join('');
    }

    // Tabla reportes
    var tbodyR = document.getElementById('tabla-reportes');
    var reps = reportes?.data?.reportes ?? [];
    if (reps.length === 0) {
        document.getElementById('empty-reportes').style.display = '';
        tbodyR.parentElement.style.display = 'none';
    } else {
        tbodyR.innerHTML = reps.map(function(r) {
            return '<tr>' +
                '<td>' + escapeHtml(r.tipo_entidad) + '</td>' +
                '<td>' + escapeHtml(r.motivo) + '</td>' +
                '<td class="actions">' +
                    '<button class="btn btn-primary btn-sm" onclick="window.location.href=\'reportes.php\'">Revisar</button>' +
                '</td></tr>';
        }).join('');
    }
}

async function accionLugar(id, accion) {
    var result = await apiCall('inputs/inputs-lugares.php?action=' + accion, 'POST', { id: id, action: accion });
    if (result && result.success) {
        showToast('Lugar ' + (accion === 'aprobar' ? 'aprobado' : 'rechazado'));
        cargarDashboard();
    } else {
        showToast(result?.error?.mensaje || 'Error al procesar', 'error');
    }
}

function escapeHtml(text) {
    if (!text) return '';
    var div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}
</script>

<?php require_once 'includes/footer.php'; ?>
