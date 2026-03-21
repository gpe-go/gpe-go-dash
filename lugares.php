<?php
$currentPage = 'lugares';
$pageTitle = 'Lugares';
require_once 'includes/header.php';
require_once 'includes/sidebar.php';
?>
<div class="main-content">
    <div class="page-header">
        <h1>Lugares</h1>
    </div>

    <div class="tabs">
        <button class="tab active" onclick="cambiarTab('todos')">Todos</button>
        <button class="tab" onclick="cambiarTab('pendientes')">Pendientes</button>
        <button class="tab" onclick="cambiarTab('aprobados')">Aprobados</button>
        <button class="tab" onclick="cambiarTab('rechazados')">Rechazados</button>
    </div>

    <div class="search-bar">
        <input type="text" class="form-control" id="busqueda" placeholder="Buscar por nombre..." oninput="buscarLugares()">
    </div>

    <div class="card">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Nombre</th>
                    <th>Categoria</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody id="tabla-lugares"></tbody>
        </table>
        <div class="empty-state" id="empty-lugares" style="display:none;">
            <p>No se encontraron lugares.</p>
        </div>
    </div>

    <div class="pagination" id="paginacion-lugares"></div>
</div>

<!-- Modal detalle -->
<div class="modal-overlay" id="modal-detalle">
    <div class="modal">
        <div class="modal-header">
            <h2 id="detalle-titulo">Detalle del lugar</h2>
            <button class="modal-close" onclick="closeModal('modal-detalle')">&times;</button>
        </div>
        <div class="modal-body" id="detalle-body"></div>
    </div>
</div>

<!-- Modal editar -->
<div class="modal-overlay" id="modal-editar">
    <div class="modal">
        <div class="modal-header">
            <h2>Editar lugar</h2>
            <button class="modal-close" onclick="closeModal('modal-editar')">&times;</button>
        </div>
        <div class="modal-body">
            <input type="hidden" id="editar-id">
            <div class="form-group">
                <label>Nombre</label>
                <input type="text" class="form-control" id="editar-nombre">
            </div>
            <div class="form-group">
                <label>Descripcion</label>
                <textarea class="form-control" id="editar-descripcion"></textarea>
            </div>
            <div class="form-group">
                <label>Direccion</label>
                <input type="text" class="form-control" id="editar-direccion">
            </div>
            <div class="form-group">
                <label>Telefono</label>
                <input type="text" class="form-control" id="editar-telefono">
            </div>
        </div>
        <div class="modal-footer">
            <button class="btn btn-secondary" onclick="closeModal('modal-editar')">Cancelar</button>
            <button class="btn btn-primary" onclick="guardarEdicion()">Guardar</button>
        </div>
    </div>
</div>

<script>
var tabActual = 'todos';
var paginaActual = 1;
var busquedaTimer = null;

document.addEventListener('DOMContentLoaded', function() {
    cargarLugares();
});

var buscarLugares = debounce(function() {
    paginaActual = 1;
    cargarLugares();
}, 300);

function cambiarTab(tab) {
    tabActual = tab;
    paginaActual = 1;
    document.querySelectorAll('.tab').forEach(function(t) { t.classList.remove('active'); });
    event.target.classList.add('active');
    cargarLugares();
}

function cambiarPaginaLugares(pagina) {
    paginaActual = pagina;
    cargarLugares();
}

async function cargarLugares() {
    var acciones = {
        'todos': 'listar_todos',
        'pendientes': 'listar_pendientes',
        'aprobados': 'listar',
        'rechazados': 'listar_rechazados'
    };
    var action = acciones[tabActual] || 'listar_todos';
    var busqueda = document.getElementById('busqueda').value.trim();
    var url = 'inputs/inputs-lugares.php?action=' + action + '&pagina=' + paginaActual + '&por_pagina=10';
    if (busqueda) url += '&busqueda=' + encodeURIComponent(busqueda);

    var result = await apiCall(url);
    var tbody = document.getElementById('tabla-lugares');
    var empty = document.getElementById('empty-lugares');
    var lugares = result?.data?.lugares ?? [];

    if (lugares.length === 0) {
        tbody.innerHTML = '';
        tbody.parentElement.style.display = 'none';
        empty.style.display = '';
    } else {
        empty.style.display = 'none';
        tbody.parentElement.style.display = '';
        tbody.innerHTML = lugares.map(function(l) {
            var estado = l.estado || 'pendiente';
            var acciones = '';

            if (estado === 'pendiente') {
                acciones = '<button class="btn btn-success btn-sm" onclick="accionLugar(' + l.id + ',\'aprobar\')">Aprobar</button>' +
                           '<button class="btn btn-danger btn-sm" onclick="accionLugar(' + l.id + ',\'rechazar\')">Rechazar</button>';
            } else if (estado === 'aprobado') {
                acciones = '<button class="btn btn-secondary btn-sm" onclick="editarLugar(' + l.id + ')">Editar</button>' +
                           '<button class="btn btn-danger btn-sm" onclick="eliminarLugar(' + l.id + ')">Eliminar</button>';
            }
            acciones += '<button class="btn btn-secondary btn-sm" onclick="verDetalle(' + l.id + ')">Ver</button>';

            return '<tr>' +
                '<td>' + escapeHtml(l.nombre) + '</td>' +
                '<td>' + escapeHtml(l.categoria_nombre || '-') + '</td>' +
                '<td>' + renderBadgeJs(estado) + '</td>' +
                '<td class="actions">' + acciones + '</td></tr>';
        }).join('');
    }

    var total = result?.data?.total ?? 0;
    var totalPages = Math.ceil(total / 10);
    renderPagination('paginacion-lugares', paginaActual, totalPages, 'cambiarPaginaLugares');
}

async function accionLugar(id, accion) {
    var result = await apiCall('inputs/inputs-lugares.php?action=' + accion, 'POST', { id: id });
    if (result && result.success) {
        showToast('Lugar ' + (accion === 'aprobar' ? 'aprobado' : 'rechazado'));
        cargarLugares();
    } else {
        showToast(result?.error?.mensaje || 'Error', 'error');
    }
}

function eliminarLugar(id) {
    confirmAction('Estas seguro de eliminar este lugar?', async function() {
        var result = await apiCall('inputs/inputs-lugares.php?action=eliminar', 'POST', { id: id });
        if (result && result.success) {
            showToast('Lugar eliminado');
            cargarLugares();
        } else {
            showToast(result?.error?.mensaje || 'Error', 'error');
        }
    });
}

async function verDetalle(id) {
    var result = await apiCall('inputs/inputs-lugares.php?action=ver&id=' + id);
    if (result && result.success) {
        var l = result.data;
        document.getElementById('detalle-titulo').textContent = l.nombre;
        document.getElementById('detalle-body').innerHTML =
            '<p><strong>Descripcion:</strong> ' + escapeHtml(l.descripcion || 'Sin descripcion') + '</p>' +
            '<p><strong>Direccion:</strong> ' + escapeHtml(l.direccion || '-') + '</p>' +
            '<p><strong>Telefono:</strong> ' + escapeHtml(l.telefono || '-') + '</p>' +
            '<p><strong>Categoria:</strong> ' + escapeHtml(l.categoria_nombre || '-') + '</p>' +
            '<p><strong>Estado:</strong> ' + renderBadgeJs(l.estado) + '</p>';
        openModal('modal-detalle');
    }
}

async function editarLugar(id) {
    var result = await apiCall('inputs/inputs-lugares.php?action=ver&id=' + id);
    if (result && result.success) {
        var l = result.data;
        document.getElementById('editar-id').value = l.id;
        document.getElementById('editar-nombre').value = l.nombre || '';
        document.getElementById('editar-descripcion').value = l.descripcion || '';
        document.getElementById('editar-direccion').value = l.direccion || '';
        document.getElementById('editar-telefono').value = l.telefono || '';
        openModal('modal-editar');
    }
}

async function guardarEdicion() {
    var data = {
        id: document.getElementById('editar-id').value,
        nombre: document.getElementById('editar-nombre').value,
        descripcion: document.getElementById('editar-descripcion').value,
        direccion: document.getElementById('editar-direccion').value,
        telefono: document.getElementById('editar-telefono').value
    };
    var result = await apiCall('inputs/inputs-lugares.php?action=editar', 'POST', data);
    if (result && result.success) {
        showToast('Lugar actualizado');
        closeModal('modal-editar');
        cargarLugares();
    } else {
        showToast(result?.error?.mensaje || 'Error al guardar', 'error');
    }
}

function renderBadgeJs(estado) {
    var clases = { aprobado: 'badge-success', pendiente: 'badge-warning', rechazado: 'badge-danger' };
    return '<span class="badge ' + (clases[estado] || 'badge-secondary') + '">' + escapeHtml(estado) + '</span>';
}

function escapeHtml(text) {
    if (!text) return '';
    var div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}
</script>

<?php require_once 'includes/footer.php'; ?>
