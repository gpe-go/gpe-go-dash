<?php
$currentPage = 'categorias';
$pageTitle = 'Categorias';
require_once 'includes/header.php';
require_once 'includes/sidebar.php';
?>
<div class="main-content">
    <div class="page-header">
        <h1>Categorias</h1>
        <button class="btn btn-primary" onclick="abrirCrear()">Crear categoria</button>
    </div>

    <div class="card">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Nombre</th>
                    <th>Descripcion</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody id="tabla-categorias"></tbody>
        </table>
        <div class="empty-state" id="empty-categorias" style="display:none;">
            <p>No hay categorias registradas.</p>
        </div>
    </div>
</div>

<!-- Modal -->
<div class="modal-overlay" id="modal-categoria">
    <div class="modal">
        <div class="modal-header">
            <h2 id="modal-cat-titulo">Crear categoria</h2>
            <button class="modal-close" onclick="closeModal('modal-categoria')">&times;</button>
        </div>
        <div class="modal-body">
            <input type="hidden" id="cat-id">
            <div class="form-group">
                <label>Nombre *</label>
                <input type="text" class="form-control" id="cat-nombre">
            </div>
            <div class="form-group">
                <label>Descripcion</label>
                <textarea class="form-control" id="cat-descripcion"></textarea>
            </div>
        </div>
        <div class="modal-footer">
            <button class="btn btn-secondary" onclick="closeModal('modal-categoria')">Cancelar</button>
            <button class="btn btn-primary" onclick="guardarCategoria()">Guardar</button>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    cargarCategorias();
});

async function cargarCategorias() {
    var result = await apiCall('inputs/inputs-categorias.php?action=listar');
    var tbody = document.getElementById('tabla-categorias');
    var empty = document.getElementById('empty-categorias');
    var categorias = result?.data ?? [];

    if (categorias.length === 0) {
        tbody.innerHTML = '';
        tbody.parentElement.style.display = 'none';
        empty.style.display = '';
    } else {
        empty.style.display = 'none';
        tbody.parentElement.style.display = '';
        tbody.innerHTML = categorias.map(function(c) {
            return '<tr>' +
                '<td>' + escapeHtml(c.nombre) + '</td>' +
                '<td>' + escapeHtml(c.descripcion || '-') + '</td>' +
                '<td class="actions">' +
                    '<button class="btn btn-secondary btn-sm" onclick="editarCategoria(' + c.id + ',\'' + escapeAttr(c.nombre) + '\',\'' + escapeAttr(c.descripcion || '') + '\')">Editar</button>' +
                    '<button class="btn btn-danger btn-sm" onclick="eliminarCategoria(' + c.id + ')">Eliminar</button>' +
                '</td></tr>';
        }).join('');
    }
}

function abrirCrear() {
    document.getElementById('cat-id').value = '';
    document.getElementById('cat-nombre').value = '';
    document.getElementById('cat-descripcion').value = '';
    document.getElementById('modal-cat-titulo').textContent = 'Crear categoria';
    openModal('modal-categoria');
}

function editarCategoria(id, nombre, desc) {
    document.getElementById('cat-id').value = id;
    document.getElementById('cat-nombre').value = nombre;
    document.getElementById('cat-descripcion').value = desc;
    document.getElementById('modal-cat-titulo').textContent = 'Editar categoria';
    openModal('modal-categoria');
}

async function guardarCategoria() {
    var id = document.getElementById('cat-id').value;
    var data = {
        nombre: document.getElementById('cat-nombre').value,
        descripcion: document.getElementById('cat-descripcion').value
    };

    var url;
    if (id) {
        data.id = id;
        url = 'inputs/inputs-categorias.php?action=editar';
    } else {
        url = 'inputs/inputs-categorias.php?action=crear';
    }

    var result = await apiCall(url, 'POST', data);
    if (result && result.success) {
        showToast(id ? 'Categoria actualizada' : 'Categoria creada');
        closeModal('modal-categoria');
        cargarCategorias();
    } else {
        showToast(result?.error?.mensaje || 'Error al guardar', 'error');
    }
}

function eliminarCategoria(id) {
    confirmAction('Estas seguro de eliminar esta categoria?', async function() {
        var result = await apiCall('inputs/inputs-categorias.php?action=eliminar', 'POST', { id: id });
        if (result && result.success) {
            showToast('Categoria eliminada');
            cargarCategorias();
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

function escapeAttr(text) {
    return (text || '').replace(/'/g, "\\'").replace(/"/g, '&quot;');
}
</script>

<?php require_once 'includes/footer.php'; ?>
