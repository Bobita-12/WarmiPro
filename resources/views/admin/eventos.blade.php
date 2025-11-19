@extends('layouts.admin')

@section('admin-content')
<div class="w-full">
    <!-- Header -->
    <div class="bg-gradient-to-r from-orange-400 to-orange-600 p-6 text-white rounded-2xl mb-6 shadow-lg">
        <h2 class="text-2xl font-bold">Gestión de Eventos</h2>
        <p class="text-white/80">Administra los eventos de la plataforma</p>
    </div>

    <!-- Contenedor Principal -->
    <div class="grid grid-cols-1 gap-6">
        <!-- Tabla de Eventos -->
        <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
            <!-- Header con búsqueda y botón -->
            <div class="bg-gradient-to-r from-orange-400 to-orange-600 p-6 text-white flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <h3 class="text-lg font-bold">Eventos Registrados</h3>
                <button onclick="abrirModalEvento()" 
                    class="bg-white text-orange-600 px-4 py-2 rounded-lg font-semibold hover:bg-orange-100 transition flex items-center justify-center gap-2 whitespace-nowrap">
                    <i class="fas fa-plus"></i> Nuevo Evento
                </button>
            </div>

            <!-- Tabla -->
            <div class="p-6">
                @if($eventos && count($eventos) > 0)
                    <table class="w-full text-sm">
                        <thead class="bg-gray-100 border-b-2 border-gray-300">
                            <tr>
                                <th class="px-4 py-3 text-left font-semibold text-text-dark">Título</th>
                                <th class="px-4 py-3 text-left font-semibold text-text-dark">Fecha</th>
                                <th class="px-4 py-3 text-left font-semibold text-text-dark">Ubicación</th>
                                <th class="px-4 py-3 text-left font-semibold text-text-dark">Estado</th>
                                <th class="px-4 py-3 text-center font-semibold text-text-dark">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($eventos as $evento)
                                <tr class="border-b border-gray-200 hover:bg-gray-50 transition">
                                    <td class="px-4 py-3 text-text-dark font-semibold">{{ $evento['titulo'] }}</td>
                                    <td class="px-4 py-3 text-text-muted">{{ $evento['fecha'] }} {{ $evento['hora'] }}</td>
                                    <td class="px-4 py-3 text-text-muted">{{ $evento['ubicacion'] }}</td>
                                    <td class="px-4 py-3">
                                        <span class="bg-orange-100 text-orange-800 text-xs font-semibold px-2 py-1 rounded-full">
                                            {{ $evento['estado'] }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3 text-center">
                                        <button onclick="editarEvento({{ $evento['id'] }})" 
                                            class="text-primary hover:text-primary-light mx-2 transition">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <button onclick="eliminarEvento({{ $evento['id'] }})" 
                                            class="text-red-500 hover:text-red-700 mx-2 transition">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @else
                    <div class="text-center py-8 text-text-muted">
                        <i class="fas fa-calendar-times text-5xl mb-3 opacity-50"></i>
                        <p>No hay eventos registrados. ¡Crea uno nuevo!</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Modal Evento -->
<div id="modalEvento" class="modal-backdrop hidden">
    <div class="modal-content bg-white rounded-3xl shadow-2xl max-w-2xl">
        <button onclick="cerrarModalEvento()" class="modal-close-btn">
            <i class="fas fa-times"></i>
        </button>
        
        <div class="bg-gradient-to-r from-orange-400 to-orange-600 text-white p-6 rounded-t-3xl">
            <h2 class="text-2xl font-bold" id="modalEventoTitle">Nuevo Evento</h2>
        </div>

        <form id="formEvento" class="p-6 space-y-4">
            <input type="hidden" id="eventoId">

            <div>
                <label class="block text-sm font-semibold text-text-dark mb-2">Título del Evento *</label>
                <input type="text" id="eventoTitulo" required 
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-orange-500">
            </div>

            <div>
                <label class="block text-sm font-semibold text-text-dark mb-2">Descripción</label>
                <textarea id="eventoDescripcion" 
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-orange-500" 
                    rows="3"></textarea>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-semibold text-text-dark mb-2">Fecha *</label>
                    <input type="date" id="eventoFecha" required 
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-orange-500">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-text-dark mb-2">Hora *</label>
                    <input type="time" id="eventoHora" required 
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-orange-500">
                </div>
            </div>

            <div>
                <label class="block text-sm font-semibold text-text-dark mb-2">Ubicación *</label>
                <input type="text" id="eventoUbicacion" required 
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-orange-500"
                    placeholder="Ej: Ica, Virtual, Lima">
            </div>

            <div class="flex gap-3 pt-4">
                <button type="button" onclick="cerrarModalEvento()" 
                    class="flex-1 px-4 py-2 text-text-dark border-2 border-gray-300 rounded-lg hover:bg-gray-100 transition font-semibold">
                    Cancelar
                </button>
                <button type="submit" 
                    class="flex-1 px-4 py-2 bg-orange-600 text-white rounded-lg hover:bg-orange-700 transition font-semibold">
                    Guardar
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Toast Notifications -->
<div id="toastContainer" class="fixed bottom-4 right-4 z-50 space-y-2"></div>

<script>
function abrirModalEvento() {
    document.getElementById('eventoId').value = '';
    document.getElementById('modalEventoTitle').textContent = 'Nuevo Evento';
    document.getElementById('formEvento').reset();
    document.getElementById('modalEvento').classList.remove('hidden');
}

function cerrarModalEvento() {
    document.getElementById('modalEvento').classList.add('hidden');
}

function editarEvento(id) {
    // Implementar lógica de edición
    console.log('Editar evento:', id);
    abrirModalEvento();
}

function eliminarEvento(id) {
    if (confirm('¿Estás seguro de que deseas eliminar este evento?')) {
        console.log('Eliminar evento:', id);
        mostrarToast('Evento eliminado', 'success');
    }
}

function mostrarToast(mensaje, tipo = 'info') {
    const container = document.getElementById('toastContainer');
    const toast = document.createElement('div');
    
    const bgColor = tipo === 'success' ? 'bg-green-500' : tipo === 'error' ? 'bg-red-500' : 'bg-blue-500';
    const icon = tipo === 'success' ? 'fa-check-circle' : tipo === 'error' ? 'fa-exclamation-circle' : 'fa-info-circle';
    
    toast.className = `${bgColor} text-white px-6 py-3 rounded-lg shadow-lg flex items-center gap-2 animate-pulse`;
    toast.innerHTML = `<i class="fas ${icon}"></i> <span>${mensaje}</span>`;
    
    container.appendChild(toast);
    
    setTimeout(() => {
        toast.remove();
    }, 3000);
}

document.getElementById('formEvento').addEventListener('submit', function(e) {
    e.preventDefault();
    mostrarToast('Evento guardado exitosamente', 'success');
    cerrarModalEvento();
});
</script>

<style>
    .modal-backdrop {
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background-color: rgba(0, 0, 0, 0.5);
        display: flex;
        align-items: center;
        justify-content: center;
        z-index: 40;
    }

    .modal-backdrop.hidden {
        display: none;
    }

    .modal-content {
        max-height: 90vh;
        overflow-y: auto;
        animation: slideUp 0.3s ease-out;
    }

    .modal-close-btn {
        position: absolute;
        top: -12px;
        right: -12px;
        width: 40px;
        height: 40px;
        background-color: white;
        border: 2px solid #e5e7eb;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        font-size: 20px;
        color: #6b7280;
        transition: all 0.3s ease;
        z-index: 50;
    }

    .modal-close-btn:hover {
        background-color: #f3f4f6;
        color: #1f2937;
        transform: scale(1.1);
    }

    @keyframes slideUp {
        from {
            transform: translateY(20px);
            opacity: 0;
        }
        to {
            transform: translateY(0);
            opacity: 1;
        }
    }
</style>

@endsection
