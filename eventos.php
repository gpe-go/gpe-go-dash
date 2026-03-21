<?php
$currentPage = 'eventos';
$pageTitle = 'Eventos';
require_once 'includes/header.php';
require_once 'includes/sidebar.php';
?>
<div class="main-content">
    <div class="page-header">
        <h1>Eventos</h1>
        <button class="btn btn-primary" onclick="abrirCrear()">Crear evento</button>
    </div>

    <div class="tabs">
        <button class="tab active" onclick="cambiarTab('')">Todos</button>
        <button class="tab" onclick="cambiarTab('evento')">Eventos</button>
        <button class="tab" onclick="cambiarTab('noticia')">Noticias</button>
    </div>

    <div class="card">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Titulo</th>
                    <th>Tipo</th>
                    <th>Fecha inicio</th>
                    <th>Fecha fin</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody id="tabla-eventos"></tbody>
        </table>
        <div class="empty-state" id="empty-eventos" style="display:none;">
            <p>No se encontraron eventos.</p>
        </div>
    </div>

    <div class="pagination" id="paginacion-eventos"></div>
</div>

<!-- Modal crear/editar -->
<div class="modal-overlay" id="modal-evento">
    <div class="modal">
        <div class="modal-header">
            <h2 id="modal-evento-titulo">Crear evento</h2>
            <button class="modal-close" onclick="closeModal('modal-evento')">&times;</button>
        </div>
        <div class="modal-body">
            <input type="hidden" id="evento-id">
            <div class="form-group">
                <label>Titulo *</label>
                <input type="text" class="form-control" id="evento-titulo">
            </div>
            <div class="form-group">
                <label>Descripcion</label>
                <textarea class="form-control" id="evento-descripcion"></textarea>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label>Fecha inicio *</label>
                    <input type="date" class="form-control" id="evento-fecha-inicio">
                </div>
                <div class="form-group">
                    <label>Fecha fin</label>
                    <input type="date" class="form-control" id="evento-fecha-fin">
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label>Tipo</label>
                    <select class="form-control" id="evento-tipo">
                        <option value="evento">Evento</option>
                        <option value="noticia">Noticia</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Lugar</label>
                    <select class="form-control" id="evento-lugar">
                        <option value="">Sin lugar</option>
                    </select>
                </div>
            </div>
        </div>
        <div class="modal-footer">
            <button class="btn btn-secondary" onclick="closeModal('modal-evento')">Cancelar</button>
            <button class="btn btn-primary" onclick="guardarEvento()">Guardar</button>
        </div>
    </div>
</div>

<script>
var tipoActual = '';
var paginaActual = 1;

document.addEventListener('DOMContentLoaded', function() {
    cargarEventos();
});

function cambiarTab(tipo) {
    tipoActual = tipo;
    paginaActual = 1;
    document.querySelectorAll('.tab').forEach(function(t) { t.classList.remove('active'); });
    event.target.classList.add('active');
    cargarEventos();
}

function cambiarPaginaEventos(pagina) {
    paginaActual = pagina;
    cargarEventos();
}

async function cargarEventos() {
    var url = 'inputs/inputs-eventos.php?action=listar&pagina=' + paginaActual + '&por_pagina=10&incluir_pasados=1';
    if (tipoActual) url += '&tipo=' + tipoActual;

    var result = await apiCall(url);
    var tbody = document.getElementById('tabla-eventos');
    var empty = document.getElementById('empty-eventos');
    var eventos = result?.data?.eventos ?? [];

    if (eventos.length === 0) {
        tbody.innerHTML = '';
        tbody.parentElement.style.display = 'none';
        empty.style.display = '';
    } else {
        empty.style.display = 'none';
        tbody.parentElement.style.display = '';
        tbody.innerHTML = eventos.map(function(e) {
            var tipoBadge = e.tipo === 'noticia' ? 'badge-warning' : 'badge-info';
            return '<tr>' +
                '<td>' + escapeHtml(e.titulo) + '</td>' +
                '<td><span class="badge ' + tipoBadge + '">' + escapeHtml(e.tipo) + '</span></td>' +
                '<td>' + (e.fecha_inicio || '-') + '</td>' +
                '<td>' + (e.fecha_fin || '-') + '</td>' +
                '<td class="actions">' +
                    '<button class="btn btn-secondary btn-sm" onclick="editarEvento(' + e.id + ')">Editar</button>' +
                    '<button class="btn btn-danger btn-sm" onclick="eliminarEvento(' + e.id + ')">Eliminar</button>' +
                '</td></tr>';
        }).join('');
    }

    var total = result?.data?.total ?? 0;
    renderPagination('paginacion-eventos', paginaActual, Math.ceil(total / 10), 'cambiarPaginaEventos');
}

async function cargarLugaresDropdown() {
    var result = await apiCall('inputs/inputs-lugares.php?action=listar&por_pagina=100');
    var select = document.getElementById('evento-lugar');
    select.innerHTML = '<option value="">Sin lugar</option>';
    var lugares = result?.data?.lugares ?? [];
    lugares.forEach(function(l) {
        select.innerHTML += '<option value="' + l.id + '">' + escapeHtml(l.nombre) + '</option>';
    });
}

function abrirCrear() {
    document.getElementById('evento-id').value = '';
    document.getElementById('evento-titulo').value = '';
    document.getElementById('evento-descripcion').value = '';
    document.getElementById('evento-fecha-inicio').value = '';
    document.getElementById('evento-fecha-fin').value = '';
    document.getElementById('evento-tipo').value = 'evento';
    document.getElementById('evento-lugar').value = '';
    document.getElementById('modal-evento-titulo').textContent = 'Crear evento';
    cargarLugaresDropdown();
    openModal('modal-evento');
}

async function editarEvento(id) {
    var result = await apiCall('inputs/inputs-eventos.php?action=ver&id=' + id);
    if (result && result.success) {
        var e = result.data;
        document.getElementById('evento-id').value = e.id;
        document.getElementById('evento-titulo').value = e.titulo || '';
        document.getElementById('evento-descripcion').value = e.descripcion || '';
        document.getElementById('evento-fecha-inicio').value = e.fecha_inicio || '';
        document.getElementById('evento-fecha-fin').value = e.fecha_fin || '';
        document.getElementById('evento-tipo').value = e.tipo || 'evento';
        document.getElementById('modal-evento-titulo').textContent = 'Editar evento';
        await cargarLugaresDropdown();
        document.getElementById('evento-lugar').value = e.id_lugar || '';
        openModal('modal-evento');
    }
}

async function guardarEvento() {
    var id = document.getElementById('evento-id').value;
    var data = {
        titulo: document.getElementById('evento-titulo').value,
        descripcion: document.getElementById('evento-descripcion').value,
        fecha_inicio: document.getElementById('evento-fecha-inicio').value,
        fecha_fin: document.getElementById('evento-fecha-fin').value,
        tipo: document.getElementById('evento-tipo').value,
        id_lugar: document.getElementById('evento-lugar').value || null
    };

    var url, action;
    if (id) {
        data.id = id;
        url = 'inputs/inputs-eventos.php?action=editar';
    } else {
        url = 'inputs/inputs-eventos.php?action=crear';
    }

    var result = await apiCall(url, 'POST', data);
    if (result && result.success) {
        showToast(id ? 'Evento actualizado' : 'Evento creado');
        closeModal('modal-evento');
        cargarEventos();
    } else {
        showToast(result?.error?.mensaje || 'Error al guardar', 'error');
    }
}

function eliminarEvento(id) {
    confirmAction('Estas seguro de eliminar este evento?', async function() {
        var result = await apiCall('inputs/inputs-eventos.php?action=eliminar', 'POST', { id: id });
        if (result && result.success) {
            showToast('Evento eliminado');
            cargarEventos();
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
