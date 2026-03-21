<?php
$currentPage = 'fotos';
$pageTitle = 'Fotos';
require_once 'includes/header.php';
require_once 'includes/sidebar.php';
?>
<div class="main-content">
    <div class="page-header">
        <h1>Fotos</h1>
    </div>

    <div class="tabs">
        <button class="tab active" onclick="cambiarTipo('lugares')">Lugares</button>
        <button class="tab" onclick="cambiarTipo('eventos')">Eventos</button>
        <button class="tab" onclick="cambiarTipo('resenas')">Resenas</button>
    </div>

    <div class="search-bar">
        <select class="form-control" id="filtro-entidad" onchange="cargarFotos()" style="max-width: 300px;">
            <option value="">Selecciona...</option>
        </select>
    </div>

    <div class="photo-grid" id="grid-fotos"></div>
    <div class="empty-state" id="empty-fotos" style="display:none;">
        <p>Selecciona un elemento para ver sus fotos.</p>
    </div>
</div>

<!-- Lightbox -->
<div class="lightbox" id="lightbox" onclick="cerrarLightbox()">
    <button class="lightbox-close">&times;</button>
    <img id="lightbox-img" src="" alt="">
</div>

<script>
var tipoActual = 'lugares';

document.addEventListener('DOMContentLoaded', function() {
    cargarEntidades();
});

function cambiarTipo(tipo) {
    tipoActual = tipo;
    document.querySelectorAll('.tab').forEach(function(t) { t.classList.remove('active'); });
    event.target.classList.add('active');
    document.getElementById('grid-fotos').innerHTML = '';
    document.getElementById('empty-fotos').style.display = '';
    cargarEntidades();
}

async function cargarEntidades() {
    var select = document.getElementById('filtro-entidad');
    select.innerHTML = '<option value="">Selecciona...</option>';

    var result;
    if (tipoActual === 'lugares') {
        result = await apiCall('inputs/inputs-lugares.php?action=listar&por_pagina=100');
        var items = result?.data?.lugares ?? [];
        items.forEach(function(i) {
            select.innerHTML += '<option value="' + i.id + '">' + escapeHtml(i.nombre) + '</option>';
        });
    } else if (tipoActual === 'eventos') {
        result = await apiCall('inputs/inputs-eventos.php?action=listar&por_pagina=100&incluir_pasados=1');
        var items = result?.data?.eventos ?? [];
        items.forEach(function(i) {
            select.innerHTML += '<option value="' + i.id + '">' + escapeHtml(i.titulo) + '</option>';
        });
    } else if (tipoActual === 'resenas') {
        result = await apiCall('inputs/inputs-resenas.php?action=listar_todas&por_pagina=100');
        var items = result?.data?.resenas ?? [];
        items.forEach(function(i) {
            var label = (i.usuario_nombre || 'Usuario') + ' - ' + (i.comentario || 'Sin comentario').substring(0, 30);
            select.innerHTML += '<option value="' + i.id + '">' + escapeHtml(label) + '</option>';
        });
    }
}

async function cargarFotos() {
    var idEntidad = document.getElementById('filtro-entidad').value;
    var grid = document.getElementById('grid-fotos');
    var empty = document.getElementById('empty-fotos');

    if (!idEntidad) {
        grid.innerHTML = '';
        empty.style.display = '';
        return;
    }

    var url = 'inputs/inputs-fotos.php?action=listar&tipo=' + tipoActual + '&id_entidad=' + idEntidad;
    var result = await apiCall(url);
    var fotos = result?.data ?? [];

    if (fotos.length === 0) {
        grid.innerHTML = '';
        empty.style.display = '';
        empty.querySelector('p').textContent = 'No hay fotos para este elemento.';
    } else {
        empty.style.display = 'none';
        grid.innerHTML = fotos.map(function(f) {
            return '<div class="photo-card">' +
                '<img src="' + escapeHtml(f.url) + '" alt="Foto" onclick="abrirLightbox(\'' + escapeHtml(f.url) + '\')">' +
                '<button class="photo-delete" onclick="event.stopPropagation(); eliminarFoto(' + f.id + ')">&times;</button>' +
                '</div>';
        }).join('');
    }
}

function abrirLightbox(url) {
    document.getElementById('lightbox-img').src = url;
    document.getElementById('lightbox').classList.add('show');
}

function cerrarLightbox() {
    document.getElementById('lightbox').classList.remove('show');
}

function eliminarFoto(id) {
    confirmAction('Estas seguro de eliminar esta foto?', async function() {
        var result = await apiCall('inputs/inputs-fotos.php?action=eliminar', 'POST', { id: id, tipo: tipoActual });
        if (result && result.success) {
            showToast('Foto eliminada');
            cargarFotos();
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
