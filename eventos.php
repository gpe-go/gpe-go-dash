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
                    <th>Categoria</th>
                    <th>Fecha inicio</th>
                    <th>Fecha fin</th>
                    <th>Publicado</th>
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
            <div class="form-group">
                <label>Categoria</label>
                <select class="form-control" id="evento-categoria">
                    <option value="">Sin categoria</option>
                </select>
            </div>
            <div class="form-group" style="display:flex;align-items:center;gap:8px;">
                <input type="checkbox" id="evento-publicado" value="1" style="width:18px;height:18px;accent-color:var(--primary);cursor:pointer;">
                <label for="evento-publicado" style="margin-bottom:0;cursor:pointer;">Publicado</label>
            </div>
            <div class="form-group">
                <label>Fotos (maximo 4)</label>
                <input type="file" class="form-control" id="evento-fotos" accept="image/*" multiple onchange="previsualizarFotos(this)" style="padding: 6px;">
                <div id="fotos-preview" style="display: flex; gap: 8px; margin-top: 8px; flex-wrap: wrap;"></div>
                <small class="text-secondary" id="fotos-count">0 / 4 fotos seleccionadas</small>
            </div>
        </div>
        <div class="modal-footer">
            <button class="btn btn-secondary" onclick="closeModal('modal-evento')">Cancelar</button>
            <button class="btn btn-primary" onclick="guardarEvento()" id="btn-guardar-evento">Guardar</button>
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
                '<td>' + escapeHtml(e.categoria_evento_nombre || '-') + '</td>' +
                '<td>' + (e.fecha_inicio || '-') + '</td>' +
                '<td>' + (e.fecha_fin || '-') + '</td>' +
                '<td>' + (e.publicado == 1 ? '<span class="badge badge-success">Si</span>' : '<span class="badge badge-secondary">No</span>') + '</td>' +
                '<td class="actions">' +
                    '<button class="btn btn-secondary btn-sm" onclick="editarEvento(' + e.id + ')">Editar</button>' +
                    '<button class="btn btn-danger btn-sm" onclick="eliminarEvento(' + e.id + ')">Eliminar</button>' +
                '</td></tr>';
        }).join('');
    }

    var total = result?.data?.total ?? 0;
    renderPagination('paginacion-eventos', paginaActual, Math.ceil(total / 10), 'cambiarPaginaEventos');
}

async function cargarCategoriasEventosDropdown() {
    var result = await apiCall('inputs/inputs-eventos.php?action=listar_categorias');
    var select = document.getElementById('evento-categoria');
    select.innerHTML = '<option value="">Sin categoria</option>';
    var categorias = result?.data ?? [];
    categorias.forEach(function(c) {
        select.innerHTML += '<option value="' + c.id + '">' + escapeHtml(c.nombre) + '</option>';
    });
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
    document.getElementById('evento-categoria').value = '';
    document.getElementById('evento-publicado').checked = true;
    document.getElementById('evento-fotos').value = '';
    document.getElementById('fotos-preview').innerHTML = '';
    document.getElementById('fotos-count').textContent = '0 / 4 fotos seleccionadas';
    document.getElementById('modal-evento-titulo').textContent = 'Crear evento';
    cargarLugaresDropdown();
    cargarCategoriasEventosDropdown();
    openModal('modal-evento');
}

function previsualizarFotos(input) {
    // Keep existing photos, add new previews after them
    var preview = document.getElementById('fotos-preview');
    var countEl = document.getElementById('fotos-count');

    // Remove only new-photo previews (keep existing)
    preview.querySelectorAll('.foto-nueva').forEach(function(el) { el.remove(); });

    var existentes = preview.querySelectorAll('.foto-existente').length;
    var files = Array.from(input.files);
    var total = existentes + files.length;

    if (total > 4) {
        showToast('Maximo 4 fotos en total (ya hay ' + existentes + ' existentes)', 'warning');
        input.value = '';
        countEl.textContent = existentes + ' existente(s)';
        return;
    }

    countEl.textContent = existentes + ' existente(s) + ' + files.length + ' nueva(s)';

    files.forEach(function(file) {
        var reader = new FileReader();
        reader.onload = function(e) {
            var div = document.createElement('div');
            div.className = 'foto-nueva';
            div.style.cssText = 'position:relative;width:80px;height:80px;border-radius:6px;overflow:hidden;border:2px solid var(--success);';
            div.innerHTML = '<img src="' + e.target.result + '" style="width:100%;height:100%;object-fit:cover;">' +
                '<span style="position:absolute;bottom:0;left:0;right:0;background:var(--success);color:white;font-size:9px;text-align:center;padding:1px;">Nueva</span>';
            preview.appendChild(div);
        };
        reader.readAsDataURL(file);
    });
}

async function cargarFotosExistentes(eventoId) {
    var preview = document.getElementById('fotos-preview');
    var countEl = document.getElementById('fotos-count');
    preview.innerHTML = '';

    var result = await apiCall('inputs/inputs-fotos.php?action=listar&tipo=eventos&id_entidad=' + eventoId);
    var fotos = result?.data ?? [];

    if (fotos.length > 0) {
        countEl.textContent = fotos.length + ' foto(s) existente(s)';
        fotos.forEach(function(f) {
            var div = document.createElement('div');
            div.className = 'foto-existente';
            div.setAttribute('data-foto-id', f.id);
            div.style.cssText = 'position:relative;width:80px;height:80px;border-radius:6px;overflow:hidden;border:1px solid var(--border);';
            div.innerHTML = '<img src="' + escapeHtml(f.url) + '" style="width:100%;height:100%;object-fit:cover;">' +
                '<button onclick="eliminarFotoExistente(' + f.id + ', this.parentElement)" style="position:absolute;top:2px;right:2px;width:20px;height:20px;background:rgba(239,68,68,0.9);color:white;border:none;border-radius:50%;cursor:pointer;font-size:12px;display:flex;align-items:center;justify-content:center;line-height:1;">&times;</button>';
            preview.appendChild(div);
        });
    } else {
        countEl.textContent = '0 / 4 fotos';
    }
}

async function eliminarFotoExistente(fotoId, element) {
    confirmAction('Eliminar esta foto?', async function() {
        var result = await apiCall('inputs/inputs-fotos.php?action=eliminar', 'POST', { id: fotoId, tipo: 'eventos' });
        if (result && result.success) {
            element.remove();
            var existentes = document.querySelectorAll('.foto-existente').length;
            document.getElementById('fotos-count').textContent = existentes + ' foto(s) existente(s)';
            showToast('Foto eliminada');
        } else {
            showToast(result?.error?.mensaje || 'Error al eliminar', 'error');
        }
    });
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
        document.getElementById('evento-publicado').checked = e.publicado == 1;
        document.getElementById('evento-fotos').value = '';
        document.getElementById('fotos-preview').innerHTML = '';
        document.getElementById('fotos-count').textContent = '0 / 4 fotos seleccionadas';
        document.getElementById('modal-evento-titulo').textContent = 'Editar evento';
        await cargarLugaresDropdown();
        await cargarCategoriasEventosDropdown();
        document.getElementById('evento-lugar').value = e.id_lugar || '';
        document.getElementById('evento-categoria').value = e.id_categoria_evento || '';
        // Load existing photos
        await cargarFotosExistentes(e.id);
        openModal('modal-evento');
    }
}

async function guardarEvento() {
    var btn = document.getElementById('btn-guardar-evento');
    btn.disabled = true;
    btn.textContent = 'Guardando...';

    var id = document.getElementById('evento-id').value;
    var data = {
        titulo: document.getElementById('evento-titulo').value,
        descripcion: document.getElementById('evento-descripcion').value,
        fecha_inicio: document.getElementById('evento-fecha-inicio').value,
        fecha_fin: document.getElementById('evento-fecha-fin').value,
        tipo: document.getElementById('evento-tipo').value,
        id_lugar: document.getElementById('evento-lugar').value || null,
        id_categoria_evento: document.getElementById('evento-categoria').value || null,
        publicado: document.getElementById('evento-publicado').checked ? 1 : 0
    };

    var url;
    if (id) {
        data.id = id;
        url = 'inputs/inputs-eventos.php?action=editar';
    } else {
        url = 'inputs/inputs-eventos.php?action=crear';
    }

    var result = await apiCall(url, 'POST', data);
    if (result && result.success) {
        var eventoId = id || result.data?.id;

        // Upload photos if any
        var fotosInput = document.getElementById('evento-fotos');
        var files = fotosInput.files;
        if (files.length > 0 && eventoId) {
            btn.textContent = 'Subiendo fotos...';
            for (var i = 0; i < files.length && i < 4; i++) {
                var base64 = await fileToBase64(files[i]);
                await apiCall('inputs/inputs-fotos.php?action=subir', 'POST', {
                    tipo: 'eventos',
                    id_entidad: eventoId,
                    imagen: base64,
                    orden: i
                });
            }
        }

        showToast(id ? 'Evento actualizado' : 'Evento creado');
        closeModal('modal-evento');
        cargarEventos();
    } else {
        showToast(result?.error?.mensaje || 'Error al guardar', 'error');
    }

    btn.disabled = false;
    btn.textContent = 'Guardar';
}

function fileToBase64(file) {
    return new Promise(function(resolve) {
        var reader = new FileReader();
        reader.onload = function(e) {
            resolve(e.target.result);
        };
        reader.readAsDataURL(file);
    });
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
