<?= $this->extend('layouts/main_layout') ?>

<?= $this->section('content') ?>
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800"><?= esc($titulo) ?></h1>
    <button class="btn btn-primary shadow-sm" data-toggle="modal" data-target="#modalNuevoUsuario">
        <i class="fas fa-plus fa-sm text-white-50"></i> Nuevo Usuario
    </button>
</div>

<!-- Tabla de Usuarios -->
<div class="card shadow mb-4">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered" id="tablaUsuarios" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Rol</th>
                        <th>Permisos</th>
                        <th>Nombre</th>
                        <th>Correo</th>
                        <th>Estado</th>
                        <th class="no-orden">Acciones</th>
                    </tr>
                </thead>
                <tbody id="tbodyUsuarios">
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal -->
<div class="modal fade" id="modalNuevoUsuario" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Registrar Nuevo Usuario</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="formUsuario">
                    <div class="form-group">
                        <label>Rol</label>
                        <select class="form-control" id="rol_id" required>
                            <option value="2">Operador</option>
                            <option value="1">Administrador</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Nombre</label>
                        <input type="text" class="form-control" id="nombre" required>
                    </div>
                    <div class="form-group">
                        <label>Correo</label>
                        <input type="text" class="form-control" id="correo" required>
                    </div>
                    <div class="form-group">
                        <label>Contraseña</label>
                        <input type="password" class="form-control" id="password_hash" required>
                    </div>
                    <?= view('catalogos/_permisos', ['pre' => 'nuevo_', 'permisos' => $permisos]) ?>
                </form>

                <div id="alertaError" class="alert alert-danger d-none mt-3"></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-primary" id="btnGuardar">Guardar</button>
            </div>
        </div>
    </div>
</div>
<!-- Modal Editar Usuario -->
<div class="modal fade" id="modalEditarUsuario" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Editar Usuario</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="formEditarUsuario">
                    <input type="hidden" id="edit_id">
                    <div class="form-group">
                        <label>Nombre</label>
                        <input type="text" class="form-control" id="edit_nombre" required>
                    </div>
                    <div class="form-group">
                        <label>Rol</label>
                        <select class="form-control" id="edit_rol_id" required>
                            <option value="2">Operador</option>
                            <option value="1">Administrador</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Correo</label>
                        <input type="text" class="form-control" id="edit_correo" required>
                    </div>
                    <div class="form-group">
                        <label>Nueva contraseña <small class="text-muted">(vacío = no cambiar)</small></label>
                        <input type="password" class="form-control" id="edit_password_hash" autocomplete="new-password">
                    </div>
                    <?= view('catalogos/_permisos', ['pre' => 'edit_', 'permisos' => $permisos]) ?>
                </form>

                <div id="alertaErrorEdit" class="alert alert-danger d-none mt-3"></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-primary" id="btnActualizar">Actualizar</button>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function() {
    cargarUsuarios();

    document.getElementById('btnGuardar').addEventListener('click', function() {
        guardarUsuario();
    });
});

function cargarUsuarios() {
    fetch('<?= base_url('usuarios/list') ?>', {
        headers: { 'Accept': 'application/json' }
    })
    .then(response => response.json())
    .then(data => {
     
        TablaDatos.limpiar('#tablaUsuarios');
        
        const tbody = document.getElementById('tbodyUsuarios');
        tbody.innerHTML = ''; 

        data.forEach(usuario => {
            let estado = usuario.activo == 1 
                ? '<span class="badge badge-success">Activo</span>' 
                : '<span class="badge badge-danger">Inactivo</span>';
                

            const fila = document.createElement('tr');
            fila.innerHTML = `
                <td>${escaparHtml(usuario.id)}</td>
                <td>${usuario.rol_id == 1 ? 'Administrador' : 'Operador'}</td>
                <td>${resumenPermisos(usuario)}</td>
                <td>${escaparHtml(usuario.nombre)}</td>
                <td>${escaparHtml(usuario.correo)}</td>
                <td>${estado}</td>
                <td>
                    <button type="button" class="btn btn-primary btn-sm btnEditarUsuario"><i class="fas fa-edit"></i></button>
                    <button type="button" class="btn btn-danger btn-sm btnEliminarUsuario"><i class="fas fa-trash"></i></button>
                </td>
            `;
            fila.querySelector('.btnEditarUsuario').addEventListener('click', () => {
                editarUsuario(usuario);
            });
            fila.querySelector('.btnEliminarUsuario').addEventListener('click', () => eliminarUsuario(usuario.id));
            tbody.appendChild(fila);
        });

        TablaDatos.activar('#tablaUsuarios');
    })
    .catch(error => console.error("Error cargando la tabla:", error));
}

function guardarUsuario() {
    const datosUsuario = {
        rol_id: document.getElementById('rol_id').value,
        nombre: document.getElementById('nombre').value,
        correo: document.getElementById('correo').value,
        password_hash: document.getElementById('password_hash').value,
        permisos: permisosMarcados('nuevo_')
    };

    let btnGuardar = document.getElementById('btnGuardar');
    btnGuardar.disabled = true;

    fetch('<?= base_url('usuarios/crear') ?>', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-Requested-With': 'XMLHttpRequest'
        },
        body: JSON.stringify(datosUsuario)
    })
    .then(response => response.json())
    .then(data => {
        if (data.status === 201) {
            $('#modalNuevoUsuario').modal('hide');
            document.getElementById('formUsuario').reset();
            alternarPermisos('nuevo_');
            document.getElementById('alertaError').classList.add('d-none');
            
            cargarUsuarios(); 
            mostrarToast(data.message, 'success');
        } else {
            let divError = document.getElementById('alertaError');
            divError.textContent = data.message;
            divError.classList.remove('d-none');
        }
    })
    .catch(error => console.error('Error en fetch:', error))
    .finally(() => {
        btnGuardar.disabled = false;
    });
}

async function eliminarUsuario(id) 
{
    if (await confirmar("¿Estás seguro de eliminar este usuario?")) 
    {
        fetch(`<?= base_url('usuarios/eliminar/') ?>${id}`, 
        {
            method: 'POST',
            headers: 
            {
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.status === 200) 
            {
                mostrarToast(data.message, 'success');
                cargarUsuarios();
            } 
            else 
            {
                mostrarToast("Error: " + data.message, 'danger');
            }
        })
        .catch(error => console.error("Error al eliminar:", error));
    }
}
function editarUsuario(usuario) {
    document.getElementById('edit_id').value = usuario.id;
    document.getElementById('edit_nombre').value = usuario.nombre;
    document.getElementById('edit_rol_id').value = usuario.rol_id;
    document.getElementById('edit_correo').value = usuario.correo;
    document.getElementById('edit_password_hash').value = '';
    marcarPermisos('edit_', usuario.permisos || []);
    alternarPermisos('edit_');

    document.getElementById('alertaErrorEdit').classList.add('d-none');

    $('#modalEditarUsuario').modal('show');
}

function resumenPermisos(usuario) {
    if (usuario.rol_id == 1) return '<span class="badge badge-primary">Acceso total</span>';
    const n = (usuario.permisos || []).length;
    return n ? `<span class="badge badge-info">${n} permiso${n > 1 ? 's' : ''}</span>` : '<span class="text-muted">Solo contratos</span>';
}

function permisosMarcados(pre) {
    return Array.from(document.querySelectorAll('.permiso-' + pre + ':checked')).map(c => c.value);
}

function marcarPermisos(pre, lista) {
    document.querySelectorAll('.permiso-' + pre).forEach(c => { c.checked = lista.includes(c.value); });
    sincronizarTodos(pre);
}

function sincronizarTodos(pre) {
    const cats = Array.from(document.querySelectorAll('.permiso-' + pre + '[data-grupo="catalogos"]'));
    document.getElementById(pre + 'todosCatalogos').checked = cats.length > 0 && cats.every(c => c.checked);
}

function alternarPermisos(pre) {
    const rol = document.getElementById(pre === 'nuevo_' ? 'rol_id' : 'edit_rol_id').value;
    document.getElementById(pre + 'bloquePermisos').style.display = rol == 1 ? 'none' : '';
}

['nuevo_', 'edit_'].forEach(pre => {
    document.getElementById(pre + 'todosCatalogos').addEventListener('change', function () {
        document.querySelectorAll('.permiso-' + pre + '[data-grupo="catalogos"]').forEach(c => { c.checked = this.checked; });
    });
    document.querySelectorAll('.permiso-' + pre).forEach(c => c.addEventListener('change', () => sincronizarTodos(pre)));
    document.getElementById(pre === 'nuevo_' ? 'rol_id' : 'edit_rol_id').addEventListener('change', () => alternarPermisos(pre));
    alternarPermisos(pre);
});

// fech
document.getElementById('btnActualizar').addEventListener('click', function() 
{
    const id = document.getElementById('edit_id').value;
    
    const datosActualizados = 
    {
        nombre: document.getElementById('edit_nombre').value,
        rol_id: document.getElementById('edit_rol_id').value,
        correo: document.getElementById('edit_correo').value,
        password_hash: document.getElementById('edit_password_hash').value,
        permisos: permisosMarcados('edit_')
    };

    let btnActualizar = document.getElementById('btnActualizar');
    btnActualizar.disabled = true;
    btnActualizar.innerText = "Actualizando...";

    fetch(`<?= base_url('usuarios/actualizar/') ?>${id}`, 
    {
        method: 'POST',
        headers: 
        {
            'Content-Type': 'application/json',
            'X-Requested-With': 'XMLHttpRequest'
        },
        body: JSON.stringify(datosActualizados)
    })
    .then(response => response.json())
    .then(data => {
        if (data.status === 200) 
        {
            $('#modalEditarUsuario').modal('hide');
            cargarUsuarios();
            mostrarToast(data.message, 'success');
        } 
        else 
        {
            let divError = document.getElementById('alertaErrorEdit');
            divError.textContent = data.message || "Error de validación.";
            divError.classList.remove('d-none');
        }
    })
    .catch(error => console.error('Error en fetch:', error))
    .finally(() => 
    {
        btnActualizar.disabled = false;
        btnActualizar.innerText = "Actualizar";
    });
});
</script>
<?= $this->endSection() ?>
