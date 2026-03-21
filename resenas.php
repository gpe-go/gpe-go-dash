<?php
$currentPage = 'resenas';
$pageTitle = 'Resenas';
require_once 'includes/header.php';
require_once 'includes/sidebar.php';
?>
<div class="main-content">
    <div class="page-header">
        <h1>Resenas</h1>
    </div>

    <div class="search-bar">
        <select class="form-control" id="filtro-lugar" onchange="cargarResenas()" style="max-width: 300px;">
            <option value="">Todos los lugares</option>
        </select>
    </div>

    <div class="card">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Lugar</th>
                    <th>Usuario</th>
                    <th>Comentario</th>
                    <th>Calificacion</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody id="tabla-resenas"></tbody>
        </table>
        <div class="empty-state" id="empty-resenas" style="display:none;">
            <p>No se encontraron resenas.</p>
        </div>
    </div>

    <div class="pagination" id="paginacion-resenas"></div>
</div>

<script>
var paginaActual = 1;

document.addEventListener('DOMContentLoaded', function() {
    cargarLugaresFiltro();
    cargarResenas();
});

async function cargarLugaresFiltro() {
    var result = await apiCall('inputs/inputs-lugares.php?action=listar&por_pagina=100');
    var select = document.getElementById('filtro-lugar');
    var lugares = result?.data?.lugares ?? [];
    lugares.forEach(function(l) {
        select.innerHTML += '<option value="' + l.id + '">' + escapeHtml(l.nombre) + '</option>';
    });
}

function cambiarPaginaResenas(pagina) {
    paginaActual = pagina;
    cargarResenas();
}

async function cargarResenas() {
    var idLugar = document.getElementById('filtro-lugar').value;
    var url = 'inputs/inputs-resenas.php?action=listar_todas&pagina=' + paginaActual + '&por_pagina=10';
    if (idLugar) url += '&id_lugar=' + idLugar;

    var result = await apiCall(url);
    var tbody = document.getElementById('tabla-resenas');
    var empty = document.getElementById('empty-resenas');
    var resenas = result?.data?.resenas ?? [];

    if (resenas.length === 0) {
        tbody.innerHTML = '';
        tbody.parentElement.style.display = 'none';
        empty.style.display = '';
    } else {
        empty.style.display = 'none';
        tbody.parentElement.style.display = '';
        tbody.innerHTML = resenas.map(function(r) {
            var comentario = r.comentario || '';
            var truncado = comentario.length > 60 ? comentario.substring(0, 60) + '...' : comentario;
            return '<tr>' +
                '<td>' + escapeHtml(r.lugar_nombre || '-') + '</td>' +
                '<td>' + escapeHtml(r.usuario_nombre || '-') + '</td>' +
                '<td title="' + escapeHtml(comentario) + '">' + escapeHtml(truncado || 'Sin comentario') + '</td>' +
                '<td>' + renderStars(r.calificacion || 0) + '</td>' +
                '<td class="actions">' +
                    '<button class="btn btn-danger btn-sm" onclick="eliminarResena(' + r.id + ')">Eliminar</button>' +
                '</td></tr>';
        }).join('');
    }

    var total = result?.data?.total ?? result?.data?.total_resenas ?? 0;
    renderPagination('paginacion-resenas', paginaActual, Math.ceil(total / 10), 'cambiarPaginaResenas');
}

function eliminarResena(id) {
    confirmAction('Estas seguro de eliminar esta resena?', async function() {
        var result = await apiCall('inputs/inputs-resenas.php?action=eliminar', 'POST', { id: id });
        if (result && result.success) {
            showToast('Resena eliminada');
            cargarResenas();
        } else {
            showToast(result?.error?.mensaje || 'Error', 'error');
        }
    });
}

function escapeHtml(text) {
    if (!text) return '';
    var div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}
</script>

<?php require_once 'includes/footer.php'; ?>
