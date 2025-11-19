@extends('layouts.admin')

@section('admin-title', 'Gestión de Usuarias')
@section('admin-subtitle', 'Administra las cuentas y datos de usuarias')

@section('admin-content')
<!-- Búsqueda y Filtros -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
    <input type="text" id="searchInput" placeholder="Buscar por nombre o correo..." class="form-input md:col-span-2 rounded-lg border border-gray-300 bg-white px-4 py-2 focus:outline-none focus:ring-2 focus:ring-primary">
    <select id="statusFilter" class="form-input rounded-lg border border-gray-300 bg-white px-4 py-2 focus:outline-none focus:ring-2 focus:ring-primary">
        <option value="">Todos los estados</option>
        <option value="1">Activo</option>
        <option value="2">Inactivo</option>
    </select>
</div>

<!-- Botón Nuevo -->
<div class="mb-6">
    <button onclick="abrirFormularioNuevo()" class="bg-primary text-white py-2 px-6 rounded-lg hover:bg-primary-dark transition font-semibold shadow-md">
        <i class="fas fa-plus mr-2"></i> Nueva Usuaria
    </button>
</div>

<!-- KPIs -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
    <div class="bg-white p-6 rounded-2xl shadow-md border border-gray-100 hover:shadow-lg transition">
        <h3 class="text-sm text-gray-600 font-semibold mb-2">Total de Usuarias</h3>
        <p class="text-3xl font-bold text-gray-900">{{ $total }}</p>
    </div>
    <div class="bg-white p-6 rounded-2xl shadow-md border border-gray-100 hover:shadow-lg transition">
        <h3 class="text-sm text-gray-600 font-semibold mb-2">Activas</h3>
        <p class="text-3xl font-bold text-green-600">{{ $activas }}</p>
    </div>
    <div class="bg-white p-6 rounded-2xl shadow-md border border-gray-100 hover:shadow-lg transition">
        <h3 class="text-sm text-gray-600 font-semibold mb-2">Inactivas</h3>
        <p class="text-3xl font-bold text-red-600">{{ $inactivas }}</p>
    </div>
</div>

<!-- Tabla de Usuarias -->
<div class="space-y-4 mb-8">
    <!-- Header (Desktop) -->
    <div class="hidden md:grid grid-cols-12 gap-4 items-center font-semibold text-gray-700 px-6 py-3 bg-gray-50 rounded-lg border border-gray-200">
        <span class="col-span-2">Nombre</span>
        <span class="col-span-2">Correo</span>
        <span class="col-span-1">Teléfono</span>
        <span class="col-span-1">Rol</span>
        <span class="col-span-1">Estado</span>
        <span class="col-span-2">Registro</span>
        <span class="col-span-1">Acciones</span>
    </div>

    <!-- Filas de Usuarias -->
    <div id="usuariosContainer">
        @forelse($usuarias as $usuario)
        <div class="bg-white p-4 rounded-lg shadow-sm border border-gray-200 hover:shadow-md transition table-row-card" data-id="{{ $usuario->id_usuario }}" data-nombres="{{ strtolower($usuario->nombres . ' ' . $usuario->apellidos) }}" data-correo="{{ strtolower($usuario->correo) }}" data-estado="{{ $usuario->id_estado }}" data-nombre-real="{{ $usuario->nombres }}" data-apellido-real="{{ $usuario->apellidos }}" data-telefono="{{ $usuario->telefono }}" data-dni="{{ $usuario->dni }}" data-id-role="{{ $usuario->id_role }}">
            <div class="md:grid md:grid-cols-12 md:gap-4 md:items-center space-y-2 md:space-y-0">
                <div class="md:col-span-2">
                    <p class="md:hidden text-gray-600 text-xs font-semibold">Nombre</p>
                    <p class="font-semibold text-gray-900">{{ $usuario->nombres }} {{ $usuario->apellidos }}</p>
                </div>
                <div class="md:col-span-2">
                    <p class="md:hidden text-gray-600 text-xs font-semibold">Correo</p>
                    <p class="text-gray-600 text-sm">{{ $usuario->correo }}</p>
                </div>
                <div class="md:col-span-1">
                    <p class="md:hidden text-gray-600 text-xs font-semibold">Teléfono</p>
                    <p class="text-gray-600 text-sm">{{ $usuario->telefono }}</p>
                </div>
                <div class="md:col-span-1">
                    <p class="md:hidden text-gray-600 text-xs font-semibold">Rol</p>
                    <div>
                        @if($usuario->id_role == 1)
                            <span class="inline-block bg-blue-100 text-blue-800 text-xs font-semibold px-3 py-1 rounded-full">Usuaria</span>
                        @elseif($usuario->id_role == 2)
                            <span class="inline-block bg-purple-100 text-purple-800 text-xs font-semibold px-3 py-1 rounded-full">Psicóloga</span>
                        @else
                            <span class="inline-block bg-red-100 text-red-800 text-xs font-semibold px-3 py-1 rounded-full">Admin</span>
                        @endif
                    </div>
                </div>
                <div class="md:col-span-1">
                    <p class="md:hidden text-gray-600 text-xs font-semibold">Estado</p>
                    <div>
                        @if($usuario->id_estado == 1)
                            <span class="inline-block bg-green-100 text-green-800 text-xs font-semibold px-3 py-1 rounded-full">Activo</span>
                        @else
                            <span class="inline-block bg-gray-100 text-gray-800 text-xs font-semibold px-3 py-1 rounded-full">Inactivo</span>
                        @endif
                    </div>
                </div>
                <div class="md:col-span-2">
                    <p class="md:hidden text-gray-600 text-xs font-semibold">Registro</p>
                    <p class="text-gray-600 text-sm">{{ isset($usuario->fecha_registro) ? $usuario->fecha_registro->format('d M Y') : $usuario->created_at->format('d M Y') }}</p>
                </div>
                <div class="md:col-span-1">
                    <div class="flex gap-2">
                        <button onclick="editarUsuario({{ $usuario->id_usuario }})" class="bg-primary/20 text-primary py-1 px-3 rounded text-sm hover:bg-primary hover:text-white transition font-semibold" title="Editar">
                            <i class="fas fa-edit"></i>
                        </button>
                        <button onclick="confirmarEliminar({{ $usuario->id_usuario }})" class="bg-red-100 text-red-600 py-1 px-3 rounded text-sm hover:bg-red-600 hover:text-white transition font-semibold" title="Eliminar">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>
        @empty
        <div class="bg-white p-6 rounded-lg text-center text-gray-500 shadow-sm border border-gray-200">
            <p>No hay usuarias registradas</p>
        </div>
        @endforelse
    </div>
</div>

<!-- Métricas -->
<div class="grid md:grid-cols-2 gap-6">
    <div class="bg-white p-6 rounded-2xl shadow-md border border-gray-100 hover:shadow-lg transition">
        <h3 class="font-semibold text-gray-900 mb-4">Estadísticas de Usuarias</h3>
        <ul class="space-y-2 text-sm text-gray-600">
            <li>Total: <span class="font-bold text-primary">{{ $total }}</span></li>
            <li>Activas: <span class="font-bold text-green-600">{{ $activas }}</span></li>
            <li>Inactivas: <span class="font-bold text-red-600">{{ $inactivas }}</span></li>
        </ul>
    </div>
    
    <div class="bg-white p-6 rounded-2xl shadow-md border border-gray-100 hover:shadow-lg transition flex items-center justify-center">
        <button onclick="exportarCSV()" class="bg-primary text-white py-3 px-6 rounded-lg hover:bg-primary-dark transition font-semibold shadow-md">
            <i class="fas fa-download mr-2"></i> Exportar a CSV
        </button>
    </div>
</div>

<!-- Modal de Edición/Nuevo Usuario -->
<div id="modalUsuario" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4 pt-20 overflow-y-auto">
    <div class="bg-white rounded-lg shadow-xl w-full max-w-md my-auto flex flex-col p-6">
        <h2 id="modalTitle" class="text-2xl font-bold text-gray-900 mb-4 flex-shrink-0">Nueva Usuaria</h2>
        <form id="formUsuario" class="flex-1">
            <input type="hidden" id="usuarioId">
            
            <div class="mb-4">
                <label class="block text-sm font-semibold text-gray-700 mb-2">DNI (8 dígitos)</label>
                <input type="text" id="dni" name="dni" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary" placeholder="12345678" maxlength="8" pattern="[0-9]{8}" required>
            </div>

            <div class="mb-4">
                <label class="block text-sm font-semibold text-gray-700 mb-2">Nombre</label>
                <input type="text" id="nombres" name="nombres" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary" required>
            </div>

            <div class="mb-4">
                <label class="block text-sm font-semibold text-gray-700 mb-2">Apellido</label>
                <input type="text" id="apellidos" name="apellidos" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary" required>
            </div>

            <div class="mb-4">
                <label class="block text-sm font-semibold text-gray-700 mb-2">Correo</label>
                <input type="email" id="correo" name="correo" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary" required>
            </div>

            <div class="mb-4">
                <label class="block text-sm font-semibold text-gray-700 mb-2">Teléfono</label>
                <input type="tel" id="telefono" name="telefono" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary" placeholder="987654321" required>
            </div>

            <div class="mb-4">
                <label class="block text-sm font-semibold text-gray-700 mb-2">PIN (6 dígitos)</label>
                <input type="text" id="pin" name="pin" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary" placeholder="123456" maxlength="6" pattern="[0-9]{6}">
            </div>

            <div class="grid grid-cols-2 gap-4 mb-6">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Rol</label>
                    <select id="id_role" name="id_role" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary" required>
                        <option value="1">Usuaria</option>
                        <option value="2">Psicóloga</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Estado</label>
                    <select id="id_estado" name="id_estado" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary" required>
                        <option value="1">Activo</option>
                        <option value="2">Inactivo</option>
                    </select>
                </div>
            </div>
        </form>

        <div class="flex gap-3 flex-shrink-0 mt-6 pt-6 border-t border-gray-200">
            <button type="submit" form="formUsuario" class="flex-1 bg-primary text-white py-2 px-4 rounded-lg hover:bg-primary-dark transition font-semibold">
                Guardar
            </button>
            <button type="button" onclick="cerrarModal()" class="flex-1 bg-gray-300 text-gray-800 py-2 px-4 rounded-lg hover:bg-gray-400 transition font-semibold">
                Cancelar
            </button>
        </div>
    </div>
</div>

<script>
let usuarioActual = null;
let datosOriginales = {};

// Búsqueda en tiempo real
document.getElementById('searchInput').addEventListener('input', function() {
    filtrarUsuarios();
});

document.getElementById('statusFilter').addEventListener('change', function() {
    filtrarUsuarios();
});

function filtrarUsuarios() {
    const searchTerm = document.getElementById('searchInput').value.toLowerCase();
    const statusFilter = document.getElementById('statusFilter').value;
    const filas = document.querySelectorAll('.table-row-card');
    
    filas.forEach(fila => {
        const nombres = fila.dataset.nombres || '';
        const correo = fila.dataset.correo || '';
        const estado = fila.dataset.estado;
        
        const cumpleSearch = nombres.includes(searchTerm) || correo.includes(searchTerm);
        const cumpleStatus = !statusFilter || estado === statusFilter;
        
        fila.style.display = (cumpleSearch && cumpleStatus) ? 'block' : 'none';
    });
}

// Modal
function abrirFormularioNuevo() {
    usuarioActual = null;
    datosOriginales = {};
    document.getElementById('usuarioId').value = '';
    document.getElementById('modalTitle').textContent = 'Nueva Usuaria';
    document.getElementById('formUsuario').reset();
    document.getElementById('dni').required = true;
    document.getElementById('pin').placeholder = '123456';
    document.getElementById('pin').required = true;
    document.getElementById('modalUsuario').classList.remove('hidden');
}

function editarUsuario(id) {
    const fila = document.querySelector(`[data-id="${id}"]`);
    
    // Obtener datos de los atributos data (mucho más confiable)
    const dni = fila.getAttribute('data-dni') || '';
    const nombre = fila.getAttribute('data-nombre-real') || '';
    const apellidos = fila.getAttribute('data-apellido-real') || '';
    const correo = fila.getAttribute('data-correo') || '';
    const telefono = fila.getAttribute('data-telefono') || '';
    const rol = fila.getAttribute('data-id-role') || '1';
    const estado = fila.getAttribute('data-estado') || '1';
    
    // Guardar datos originales para comparación
    datosOriginales = {
        dni: dni,
        nombres: nombre,
        apellidos: apellidos,
        correo: correo,
        telefono: telefono,
        id_role: rol,
        id_estado: estado
    };
    
    usuarioActual = id;
    document.getElementById('usuarioId').value = id;
    document.getElementById('dni').value = dni;
    document.getElementById('nombres').value = nombre;
    document.getElementById('apellidos').value = apellidos;
    document.getElementById('correo').value = correo;
    document.getElementById('telefono').value = telefono;
    document.getElementById('pin').value = '';
    document.getElementById('pin').placeholder = 'Ingresa nuevo PIN (6 dígitos) - Opcional';
    document.getElementById('pin').required = false;
    document.getElementById('id_role').value = rol;
    document.getElementById('id_estado').value = estado;
    
    document.getElementById('modalTitle').textContent = 'Editar Usuaria';
    document.getElementById('modalUsuario').classList.remove('hidden');
}

function cerrarModal() {
    document.getElementById('modalUsuario').classList.add('hidden');
    document.getElementById('formUsuario').reset();
    datosOriginales = {};
}

document.getElementById('formUsuario').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const id = document.getElementById('usuarioId').value;
    const pin = document.getElementById('pin').value;
    
    if (id) {
        // Actualización (edición) - PIN es opcional
        
        // Si hay PIN, validar que tenga 6 dígitos
        if (pin && (pin.length !== 6 || isNaN(pin))) {
            alert('El PIN debe tener exactamente 6 dígitos');
            return;
        }
        
        // Construir objeto solo con campos que cambiaron
        const data = {};
        
        const dni = document.getElementById('dni').value;
        const nombres = document.getElementById('nombres').value;
        const apellidos = document.getElementById('apellidos').value;
        const correo = document.getElementById('correo').value;
        const telefono = document.getElementById('telefono').value;
        const id_role = document.getElementById('id_role').value;
        const id_estado = document.getElementById('id_estado').value;
        
        if (dni !== datosOriginales.dni) data.dni = dni;
        if (nombres !== datosOriginales.nombres) data.nombres = nombres;
        if (apellidos !== datosOriginales.apellidos) data.apellidos = apellidos;
        if (correo !== datosOriginales.correo) data.correo = correo;
        if (telefono !== datosOriginales.telefono) data.telefono = telefono;
        if (id_role !== datosOriginales.id_role) data.id_role = id_role;
        if (id_estado !== datosOriginales.id_estado) data.id_estado = id_estado;
        
        // PIN solo se envía si fue completado
        if (pin) {
            data.pin = pin;
        }
        
        // Actualizar
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
        fetch(`/admin/usuarios/${id}`, {
            method: 'PUT',
            headers: {
                'X-CSRF-TOKEN': csrfToken,
                'Content-Type': 'application/json'
            },
            body: JSON.stringify(data)
        })
        .then(response => {
            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }
            return response.json();
        })
        .then(result => {
            if (result.success) {
                cerrarModal();
                location.reload();
            } else {
                alert('Error: ' + (result.error || result.message || 'Error desconocido'));
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Error al actualizar: ' + error.message);
        });
    } else {
        // Crear nuevo - PIN es obligatorio
        if (!pin || pin.length !== 6 || isNaN(pin)) {
            alert('El PIN debe tener exactamente 6 dígitos');
            return;
        }
        
        const data = {
            nombres: document.getElementById('nombres').value,
            apellidos: document.getElementById('apellidos').value,
            correo: document.getElementById('correo').value,
            telefono: document.getElementById('telefono').value,
            pin: pin,
            id_role: document.getElementById('id_role').value,
            id_estado: document.getElementById('id_estado').value
        };
        
        // Crear nuevo
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
        fetch('/admin/usuarios', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': csrfToken,
                'Content-Type': 'application/json'
            },
            body: JSON.stringify(data)
        })
        .then(response => {
            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }
            return response.json();
        })
        .then(result => {
            if (result.success) {
                cerrarModal();
                location.reload();
            } else {
                alert('Error: ' + (result.error || result.message || 'Error desconocido'));
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Error al crear usuario: ' + error.message);
        });
    }
});

function confirmarEliminar(id) {
    if (confirm('¿Estás segura de que deseas eliminar este usuario?')) {
        eliminarUsuario(id);
    }
}

function eliminarUsuario(id) {
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
    fetch(`/admin/usuarios/${id}`, {
        method: 'DELETE',
        headers: {
            'X-CSRF-TOKEN': csrfToken,
            'Content-Type': 'application/json'
        }
    })
    .then(response => {
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }
        return response.json();
    })
    .then(result => {
        if (result.success) {
            document.querySelector(`[data-id="${id}"]`).remove();
            alert('Usuario eliminado correctamente');
        } else {
            alert('Error al eliminar: ' + (result.error || 'Error desconocido'));
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Error al eliminar el usuario: ' + error.message);
    });
}

function exportarCSV() {
    const filas = document.querySelectorAll('.table-row-card:not([style*="display: none"])');
    let csv = 'Nombre,Correo,Teléfono,Rol,Estado,Registro\n';
    
    filas.forEach(fila => {
        const nombre = fila.querySelector('p.font-semibold')?.textContent?.trim() || '';
        
        // Extraer datos de las celdas específicas
        const colspans = fila.querySelectorAll('[class*="md:col-span"]');
        let correo = '';
        let telefono = '';
        let rol = '';
        let estado = '';
        let registro = '';
        
        // Buscar en cada celda
        const celdas = Array.from(fila.querySelectorAll('.md\\:col-span-2, .md\\:col-span-1'));
        if (celdas.length >= 5) {
            correo = celdas[1]?.querySelector('.text-sm')?.textContent?.trim() || '';
            telefono = celdas[2]?.querySelector('.text-sm')?.textContent?.trim() || '';
            rol = celdas[3]?.querySelector('.rounded-full')?.textContent?.trim() || '';
            estado = celdas[4]?.querySelector('.rounded-full')?.textContent?.trim() || '';
            registro = celdas[5]?.querySelector('.text-sm')?.textContent?.trim() || '';
        }
        
        // Escapar comillas en campos
        const escape = (str) => str.replace(/"/g, '""');
        
        csv += `"${escape(nombre)}","${escape(correo)}","${escape(telefono)}","${escape(rol)}","${escape(estado)}","${escape(registro)}"\n`;
    });
    
    const blob = new Blob([csv], { type: 'text/csv;charset=utf-8;' });
    const link = document.createElement('a');
    const url = URL.createObjectURL(blob);
    
    link.setAttribute('href', url);
    link.setAttribute('download', `usuarias_${new Date().toISOString().split('T')[0]}.csv`);
    link.style.visibility = 'hidden';
    
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);
}

// Cerrar modal al hacer click fuera
document.getElementById('modalUsuario').addEventListener('click', function(e) {
    if (e.target === this) {
        cerrarModal();
    }
});
</script>
@endsection