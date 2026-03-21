<?php
$currentPage = 'reportes';
$pageTitle = 'Reportes';
require_once 'includes/header.php';
require_once 'includes/sidebar.php';
?>
<div class="main-content">
    <div class="page-header">
        <h1>Reportes</h1>
    </div>

    <div class="tabs">
        <button class="tab active" onclick="cambiarTab('pendiente')">Pendientes</button>
        <button class="tab" onclick="cambiarTab('revisado')">Revisados</button>
        <button class="tab" onclick="cambiarTab('descartado')">Descartados</button>
    </div>

    <div class="card">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Tipo</th>
                    <th>Motivo</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody id="tabla-reportes"></tbody>
        </table>
        <div class="empty-state" id="empty-reportes" style="display:none;">
            <p>No se encontraron reportes.</p>
        </div>
    </div>

    <div class="pagination" id="paginacion-reportes"></div>
</div>

<script>
var estadoActual = 'pendiente';
var paginaActual = 1;

document.addEventListener('DOMContentLoaded', function() {
    cargarReportes();
});

function cambiarTab(estado) {
    estadoActual = estado;
    paginaActual = 1;
    document.querySelectorAll('.tab').forEach(function(t) { t.classList.remove('active'); });
    event.target.classList.add('active');
    cargarReportes();
}

function cambiarPaginaReportes(pagina) {
    paginaActual = pagina;
    cargarReportes();
}

async function cargarReportes() {
    var url = 'inputs/inputs-reportes.php?action=listar&estado=' + estadoActual + '&pagina=' + paginaActual + '&por_pagina=10';
    var result = await apiCall(url);
    var tbody = document.getElementById('tabla-reportes');
    var empty = document.getElementById('empty-reportes');
    var reportes = result?.data?.reportes ?? [];

    if (reportes.length === 0) {
        tbody.innerHTML = '';
        tbody.parentElement.style.display = 'none';
        empty.style.display = '';
    } else {
        empty.style.display = 'none';
        tbody.parentElement.style.display = '';
        tbody.innerHTML = reportes.map(function(r) {
            var estadoBadge = { pendiente: 'badge-warning', revisado: 'badge-success', descartado: 'badge-secondary' };
            var acciones = '';
            if (r.estado === 'pendiente') {
                acciones = '<button class="btn btn-success btn-sm" onclick="revisarReporte(' + r.id + ',\'revisado\')">Revisado</button>' +
                           '<button class="btn btn-secondary btn-sm" onclick="revisarReporte(' + r.id + ',\'descartado\')">Descartar</button>';
            }
            return '<tr>' +
                '<td>' + escapeHtml(r.tipo_entidad) + ' #' + r.id_entidad + '</td>' +
                '<td>' + escapeHtml(r.motivo) + '</td>' +
                '<td><span class="badge ' + (estadoBadge[r.estado] || 'badge-secondary') + '">' + escapeHtml(r.estado) + '</span></td>' +
                '<td class="actions">' + acciones + '</td></tr>';
        }).join('');
    }

    var total = result?.data?.total ?? 0;
    renderPagination('paginacion-reportes', paginaActual, Math.ceil(total / 10), 'cambiarPaginaReportes');
}

async function revisarReporte(id, estado) {
    var result = await apiCall('inputs/inputs-reportes.php?action=revisar', 'POST', { id: id, estado: estado });
    if (result && result.success) {
        showToast('Reporte ' + (estado === 'revisado' ? 'marcado como revisado' : 'descartado'));
        cargarReportes();
    } else {
        showToast(result?.error?.mensaje || 'Error', 'error');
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
