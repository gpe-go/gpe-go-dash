<?php
$currentPage = 'usuarios';
$pageTitle = 'Usuarios';
require_once 'includes/header.php';
require_once 'includes/sidebar.php';
?>
<div class="main-content">
    <div class="page-header">
        <h1>Usuarios</h1>
    </div>

    <div class="card">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Nombre</th>
                    <th>Email</th>
                    <th>Rol</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody id="tabla-usuarios"></tbody>
        </table>
        <div class="empty-state" id="empty-usuarios" style="display:none;">
            <p>No se encontraron usuarios.</p>
        </div>
    </div>

    <div class="pagination" id="paginacion-usuarios"></div>
</div>

<script>
var paginaActual = 1;

document.addEventListener('DOMContentLoaded', function() {
    cargarUsuarios();
});

function cambiarPaginaUsuarios(pagina) {
    paginaActual = pagina;
    cargarUsuarios();
}

async function cargarUsuarios() {
    var url = 'inputs/inputs-usuarios.php?action=listar&pagina=' + paginaActual + '&por_pagina=10';
    var result = await apiCall(url);
    var tbody = document.getElementById('tabla-usuarios');
    var empty = document.getElementById('empty-usuarios');
    var usuarios = result?.data?.usuarios ?? [];

    if (usuarios.length === 0) {
        tbody.innerHTML = '';
        tbody.parentElement.style.display = 'none';
        empty.style.display = '';
    } else {
        empty.style.display = 'none';
        tbody.parentElement.style.display = '';
        tbody.innerHTML = usuarios.map(function(u) {
            var rolBadge = { admin: 'badge-danger', moderador: 'badge-warning', comercio: 'badge-info', publico: 'badge-secondary' };
            return '<tr>' +
                '<td>' + escapeHtml(u.nombre) + '</td>' +
                '<td>' + escapeHtml(u.email) + '</td>' +
                '<td><span class="badge ' + (rolBadge[u.rol] || 'badge-secondary') + '">' + escapeHtml(u.rol) + '</span></td>' +
                '<td>' +
                    '<select class="form-control" style="width: auto; display: inline-block; padding: 4px 8px; font-size: 12px;" onchange="cambiarRol(' + u.id + ', this.value)">' +
                        '<option value="publico"' + (u.rol === 'publico' ? ' selected' : '') + '>Publico</option>' +
                        '<option value="comercio"' + (u.rol === 'comercio' ? ' selected' : '') + '>Comercio</option>' +
                        '<option value="moderador"' + (u.rol === 'moderador' ? ' selected' : '') + '>Moderador</option>' +
                        '<option value="admin"' + (u.rol === 'admin' ? ' selected' : '') + '>Admin</option>' +
                    '</select>' +
                '</td></tr>';
        }).join('');
    }

    var total = result?.data?.total ?? 0;
    renderPagination('paginacion-usuarios', paginaActual, Math.ceil(total / 10), 'cambiarPaginaUsuarios');
}

async function cambiarRol(id, nuevoRol) {
    var result = await apiCall('inputs/inputs-usuarios.php?action=cambiar_rol', 'POST', { id: id, rol: nuevoRol });
    if (result && result.success) {
        showToast('Rol actualizado');
        cargarUsuarios();
    } else {
        showToast(result?.error?.mensaje || 'Error al cambiar rol', 'error');
        cargarUsuarios();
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
