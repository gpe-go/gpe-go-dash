<?php
$currentPage = 'emergencias';
$pageTitle = 'Contactos de Emergencia';
require_once 'includes/header.php';
require_once 'includes/sidebar.php';
?>
<div class="main-content">
    <div class="page-header">
        <h1>Contactos de Emergencia</h1>
        <button class="btn btn-primary" onclick="abrirCrear()">Agregar contacto</button>
    </div>

    <div class="card">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Nombre</th>
                    <th>Descripcion</th>
                    <th>Telefono</th>
                    <th>Tipo</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody id="tabla-emergencias"></tbody>
        </table>
        <div class="empty-state" id="empty-emergencias" style="display:none;">
            <p>No hay contactos de emergencia registrados.</p>
        </div>
    </div>
</div>

<!-- Modal -->
<div class="modal-overlay" id="modal-emergencia">
    <div class="modal">
        <div class="modal-header">
            <h2 id="modal-em-titulo">Agregar contacto</h2>
            <button class="modal-close" onclick="closeModal('modal-emergencia')">&times;</button>
        </div>
        <div class="modal-body">
            <input type="hidden" id="em-id">
            <div class="form-group">
                <label>Nombre *</label>
                <input type="text" class="form-control" id="em-nombre" placeholder="Ej: Bomberos">
            </div>
            <div class="form-group">
                <label>Descripcion</label>
                <input type="text" class="form-control" id="em-descripcion" placeholder="Ej: Estacion Guadalupe">
            </div>
            <div class="form-group">
                <label>Telefono *</label>
                <input type="tel" class="form-control" id="em-telefono" placeholder="Ej: 8112345678">
            </div>
            <div class="form-group">
                <label>Tipo *</label>
                <select class="form-control" id="em-tipo">
                    <option value="emergencia">Emergencia</option>
                    <option value="institucional">Institucional</option>
                </select>
            </div>
        </div>
        <div class="modal-footer">
            <button class="btn btn-secondary" onclick="closeModal('modal-emergencia')">Cancelar</button>
            <button class="btn btn-primary" onclick="guardarEmergencia()">Guardar</button>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    cargarEmergencias();
});

async function cargarEmergencias() {
    var result = await apiCall('inputs/inputs-emergencias.php?action=listar');
    var tbody = document.getElementById('tabla-emergencias');
    var empty = document.getElementById('empty-emergencias');
    var contactos = result?.data ?? [];

    if (contactos.length === 0) {
        tbody.innerHTML = '';
        tbody.parentElement.style.display = 'none';
        empty.style.display = '';
    } else {
        empty.style.display = 'none';
        tbody.parentElement.style.display = '';
        tbody.innerHTML = contactos.map(function(c) {
            var tipoLabel = c.tipo === 'institucional' ? 'Institucional' : 'Emergencia';
            var tipoClass = c.tipo === 'institucional' ? 'badge-info' : 'badge-warning';
            return '<tr>' +
                '<td>' + escapeHtml(c.nombre) + '</td>' +
                '<td>' + escapeHtml(c.descripcion || '-') + '</td>' +
                '<td>' + escapeHtml(c.telefono) + '</td>' +
                '<td><span class="badge ' + tipoClass + '">' + tipoLabel + '</span></td>' +
                '<td class="actions">' +
                    '<button class="btn btn-secondary btn-sm" onclick="editarEmergencia(' + c.id + ')">Editar</button>' +
                    '<button class="btn btn-danger btn-sm" onclick="eliminarEmergencia(' + c.id + ')">Eliminar</button>' +
                '</td></tr>';
        }).join('');
    }
}

function abrirCrear() {
    document.getElementById('em-id').value = '';
    document.getElementById('em-nombre').value = '';
    document.getElementById('em-descripcion').value = '';
    document.getElementById('em-telefono').value = '';
    document.getElementById('em-tipo').value = 'emergencia';
    document.getElementById('modal-em-titulo').textContent = 'Agregar contacto';
    openModal('modal-emergencia');
}

async function editarEmergencia(id) {
    var result = await apiCall('inputs/inputs-emergencias.php?action=ver&id=' + id);
    if (result && result.success) {
        var c = result.data;
        document.getElementById('em-id').value = c.id;
        document.getElementById('em-nombre').value = c.nombre || '';
        document.getElementById('em-descripcion').value = c.descripcion || '';
        document.getElementById('em-telefono').value = c.telefono || '';
        document.getElementById('em-tipo').value = c.tipo || 'emergencia';
        document.getElementById('modal-em-titulo').textContent = 'Editar contacto';
        openModal('modal-emergencia');
    }
}

async function guardarEmergencia() {
    var id = document.getElementById('em-id').value;
    var data = {
        nombre: document.getElementById('em-nombre').value,
        descripcion: document.getElementById('em-descripcion').value,
        telefono: document.getElementById('em-telefono').value,
        tipo: document.getElementById('em-tipo').value
    };

    var url;
    if (id) {
        data.id = id;
        url = 'inputs/inputs-emergencias.php?action=editar';
    } else {
        url = 'inputs/inputs-emergencias.php?action=crear';
    }

    var result = await apiCall(url, 'POST', data);
    if (result && result.success) {
        showToast(id ? 'Contacto actualizado' : 'Contacto creado');
        closeModal('modal-emergencia');
        cargarEmergencias();
    } else {
        showToast(result?.error?.mensaje || 'Error al guardar', 'error');
    }
}

function eliminarEmergencia(id) {
    confirmAction('Estas seguro de eliminar este contacto?', async function() {
        var result = await apiCall('inputs/inputs-emergencias.php?action=eliminar', 'POST', { id: id });
        if (result && result.success) {
            showToast('Contacto eliminado');
            cargarEmergencias();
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
