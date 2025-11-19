<!-- Modals Container -->
<div id="modal-backdrop" class="modal-backdrop hidden" onclick="closeModal(event)">
    
    <!-- Modal Genérico de Confirmación de Borrado -->
    <div id="modal-content-delete-confirm" class="modal-content glassmorphism-card p-8 rounded-2xl shadow-xl">
        <button class="modal-close-btn" onclick="closeModal(event)">&times;</button>
        <div class="text-center">
            <i class="fas fa-exclamation-triangle text-red-500 text-5xl mb-6"></i>
            <h3 class="text-2xl font-serif font-bold text-text-dark mb-4">¿Estás segura?</h3>
            <p class="text-text-muted mb-8">Esta acción no se puede deshacer. El elemento se eliminará permanentemente.</p>
            <div class="flex gap-4 justify-center">
                <button onclick="closeModal(event)" class="w-1/2 bg-gray-300 text-text-dark py-3 px-6 rounded-full font-bold hover:bg-gray-400 transition">Cancelar</button>
                <button id="modal-delete-confirm-btn" class="w-1/2 bg-red-600 text-white py-3 px-6 rounded-full font-bold text-lg hover:bg-red-700 transition shadow-md">Sí, Eliminar</button>
            </div>
        </div>
    </div>

    <!-- Modal Añadir/Editar Producto -->
    <div id="modal-content-add-producto" class="modal-content bg-white rounded-lg shadow-xl flex flex-col" style="max-width: 900px; width: calc(100vw - 2rem); max-height: 90vh; margin: 0 auto;">
        <div class="flex items-center justify-between p-6 bg-primary text-white rounded-t-lg flex-shrink-0">
            <h3 id="modal-producto-title" class="text-2xl font-bold">✨ Nuevo Producto</h3>
            <button class="text-white hover:text-gray-200 text-3xl leading-none" onclick="closeModal(event)">&times;</button>
        </div>
        
        <!-- Contenido scrolleable -->
        <form class="flex-1 overflow-y-auto p-6 space-y-4 scroll-content">
            <input type="hidden" id="producto-id">
            <div>
                <label for="producto-nombre" class="block text-sm font-semibold text-gray-700 mb-2">Nombre del Producto *</label>
                <input type="text" id="producto-nombre" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary" placeholder="Ej: Llavero WARMI" required>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label for="producto-precio" class="block text-sm font-semibold text-gray-700 mb-2">Precio (S/) *</label>
                    <input type="number" id="producto-precio" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary" step="0.01" placeholder="99.99" required>
                </div>
                <div>
                    <label for="producto-stock" class="block text-sm font-semibold text-gray-700 mb-2">Stock *</label>
                    <input type="number" id="producto-stock" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary" placeholder="50" required>
                </div>
            </div>
            <div>
                <label for="producto-categoria" class="block text-sm font-semibold text-gray-700 mb-2">Categoría *</label>
                <select id="producto-categoria" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary" required>
                    <option value="">Selecciona una categoría</option>
                    <option>Ropa</option>
                    <option>Accesorios</option>
                    <option>Libros</option>
                    <option>Otros</option>
                </select>
            </div>
            <div>
                <label for="producto-img" class="block text-sm font-semibold text-gray-700 mb-2">URL de Imagen</label>
                <input type="url" id="producto-img" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary" placeholder="https://...">
            </div>
            <div>
                <label for="producto-desc" class="block text-sm font-semibold text-gray-700 mb-2">Descripción</label>
                <textarea id="producto-desc" rows="3" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary" placeholder="Descripción del producto..."></textarea>
            </div>
        </form>
        
        <!-- Botones pegados al fondo -->
        <div class="flex gap-3 flex-shrink-0 p-6 border-t border-gray-200 bg-gray-50">
            <button type="submit" class="flex-1 bg-primary text-white py-2 px-4 rounded-lg hover:bg-primary-dark transition font-semibold" onclick="guardarProducto()">Guardar Producto</button>
            <button type="button" class="flex-1 bg-gray-300 text-gray-800 py-2 px-4 rounded-lg hover:bg-gray-400 transition font-semibold" onclick="closeModal(event)">Cancelar</button>
        </div>
    </div>

    <!-- Modal Añadir/Editar Recurso -->
    <div id="modal-content-add-recurso" class="modal-content bg-white rounded-lg shadow-xl flex flex-col" style="max-width: 900px; width: calc(100vw - 2rem); max-height: 90vh; margin: 0 auto;">
        <div class="flex items-center justify-between p-6 bg-gradient-to-r from-primary to-purple-600 text-white rounded-t-lg flex-shrink-0">
            <div>
                <h3 id="modal-recurso-title" class="text-2xl font-bold">📖 Nuevo Recurso</h3>
                <p class="text-xs text-white/80 mt-0.5">Añade un nuevo recurso a la biblioteca</p>
            </div>
            <button class="text-white hover:text-gray-200 text-3xl leading-none" onclick="closeModal(event)">&times;</button>
        </div>
        
        <!-- Contenido scrolleable -->
        <form id="form-recurso" class="flex-1 overflow-y-auto p-6 space-y-4 scroll-content">
            <input type="hidden" id="recurso-id">
            
            <div>
                <label for="recurso-titulo" class="block text-sm font-bold text-primary mb-2">📖 Título</label>
                <input type="text" id="recurso-titulo" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary" placeholder="Ej: El Síndrome de la Impostora">
            </div>
            
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label for="recurso-tipo" class="block text-sm font-bold text-blue-600 mb-2">📚 Tipo</label>
                    <select id="recurso-tipo" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary">
                        <option value="articulo">Artículo</option>
                        <option value="video">Video</option>
                        <option value="documento">Documento</option>
                        <option value="audio">Audio</option>
                    </select>
                </div>
                <div>
                    <label for="recurso-autor" class="block text-sm font-bold text-green-600 mb-2">✍️ Autor</label>
                    <input type="text" id="recurso-autor" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary" placeholder="Ej: Ana de Armas">
                </div>
            </div>
            
            <div>
                <label for="recurso-enlace" class="block text-sm font-bold text-amber-600 mb-2">🔗 Enlace</label>
                <input type="url" id="recurso-enlace" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary" placeholder="https://...">
            </div>
            
            <div>
                <label for="recurso-desc" class="block text-sm font-bold text-rose-600 mb-2">📝 Descripción</label>
                <textarea id="recurso-desc" rows="4" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary" placeholder="Describe el recurso..."></textarea>
            </div>
            
            <div class="bg-blue-50/50 border border-blue-200/30 rounded-lg p-3">
                <p class="text-xs text-text-muted"><i class="fas fa-info-circle text-blue-500 mr-1"></i>Completa todos los campos para guardar el recurso.</p>
            </div>
        </form>
        
        <!-- Botones pegados al fondo -->
        <div class="flex gap-3 flex-shrink-0 p-6 border-t border-gray-200 bg-gray-50">
            <button type="submit" form="form-recurso" onclick="guardarRecurso()" class="flex-1 bg-gradient-to-r from-primary to-purple-600 text-white py-2 px-4 rounded-lg hover:shadow-lg transition font-semibold">Guardar Recurso</button>
            <button type="button" class="flex-1 bg-gray-300 text-gray-800 py-2 px-4 rounded-lg hover:bg-gray-400 transition font-semibold" onclick="closeModal(event)">Cancelar</button>
        </div>
    </div>
    
    <!-- Modal Añadir/Editar Evento -->
    <div id="modal-content-add-evento" class="modal-content bg-white rounded-lg shadow-xl flex flex-col" style="max-width: 900px; width: calc(100vw - 2rem); max-height: 90vh; margin: 0 auto;">
        <div class="flex items-center justify-between p-6 bg-gradient-to-r from-primary to-purple-600 text-white rounded-t-lg flex-shrink-0">
            <div>
                <h3 id="modal-evento-title" class="text-2xl font-bold">📅 Nuevo Evento</h3>
                <p class="text-xs text-white/80 mt-0.5">Crea o edita un evento</p>
            </div>
            <button class="text-white hover:text-gray-200 text-3xl leading-none" onclick="closeModal(event)">&times;</button>
        </div>
        
        <!-- Contenido scrolleable -->
        <form id="form-evento" class="flex-1 overflow-y-auto p-6 space-y-4 scroll-content">
            <input type="hidden" id="evento-id">
            
            <div>
                <label for="evento-titulo" class="block text-sm font-semibold text-gray-700 mb-2">Título del Evento *</label>
                <input type="text" id="evento-titulo" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary text-base" placeholder="Ej: Taller de Defensa Emocional" required>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label for="evento-fecha" class="block text-sm font-semibold text-gray-700 mb-2">Fecha *</label>
                    <input type="date" id="evento-fecha" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary text-base" required>
                </div>
                <div>
                    <label for="evento-hora" class="block text-sm font-semibold text-gray-700 mb-2">Hora *</label>
                    <input type="time" id="evento-hora" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary text-base" required>
                </div>
            </div>
            
            <div>
                <label for="evento-desc" class="block text-sm font-semibold text-gray-700 mb-2">Descripción</label>
                <textarea id="evento-desc" rows="5" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary text-base" placeholder="Descripción del evento..."></textarea>
            </div>
        </form>
        
        <!-- Botones pegados al fondo -->
        <div class="flex gap-3 flex-shrink-0 p-6 border-t border-gray-200 bg-gray-50 rounded-b-lg">
            <button type="submit" form="form-evento" onclick="guardarEvento()" class="flex-1 bg-primary text-white py-3 px-4 rounded-lg hover:bg-primary-dark transition font-semibold">Guardar Evento</button>
            <button type="button" class="flex-1 bg-gray-300 text-gray-800 py-3 px-4 rounded-lg hover:bg-gray-400 transition font-semibold" onclick="closeModal(event)">Cancelar</button>
        </div>
    </div>
    
    <!-- Modal Editar Plan -->
    <div id="modal-content-edit-plan" class="modal-content bg-white rounded-lg shadow-xl flex flex-col" style="max-width: 900px; width: calc(100vw - 2rem); max-height: 90vh; margin: 0 auto;">
        <div class="flex items-center justify-between p-6 bg-gradient-to-r from-primary to-purple-600 text-white rounded-t-lg flex-shrink-0">
            <div>
                <h3 id="modal-plan-title" class="text-2xl font-bold">📋 Editar Plan</h3>
                <p class="text-xs text-white/80 mt-0.5">Modifica los detalles del plan</p>
            </div>
            <button class="text-white hover:text-gray-200 text-3xl leading-none" onclick="closeModal(event)">&times;</button>
        </div>
        
        <!-- Contenido scrolleable -->
        <form class="flex-1 overflow-y-auto p-6 space-y-4 scroll-content">
            <input type="hidden" id="plan-id">
            
            <div class="bg-gradient-to-br from-primary/5 to-purple-100/20 p-4 rounded-lg border border-primary/20">
                <label for="plan-nombre" class="block text-sm font-bold text-primary mb-2">Nombre del Plan</label>
                <input type="text" id="plan-nombre" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary bg-white/80" disabled>
            </div>
            
            <div class="grid grid-cols-2 gap-4">
                <div class="bg-gradient-to-br from-blue-50 to-blue-100/20 p-4 rounded-lg border border-blue-200/50">
                    <label for="plan-precio" class="block text-sm font-bold text-blue-600 mb-2">💰 Precio (S/)</label>
                    <input type="number" id="plan-precio" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary" step="0.01" placeholder="0.00">
                </div>
                <div class="bg-gradient-to-br from-green-50 to-green-100/20 p-4 rounded-lg border border-green-200/50">
                    <label for="plan-duracion" class="block text-sm font-bold text-green-600 mb-2">⏱️ Meses</label>
                    <input type="number" id="plan-duracion" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary" min="1" placeholder="1">
                </div>
            </div>
            
            <div class="bg-gradient-to-br from-amber-50 to-amber-100/20 p-4 rounded-lg border border-amber-200/50">
                <label for="plan-desc" class="block text-sm font-bold text-amber-600 mb-2">📝 Descripción</label>
                <textarea id="plan-desc" rows="4" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary" placeholder="Describe los beneficios..."></textarea>
            </div>
            
            <div class="bg-blue-50/50 border border-blue-200/30 rounded-lg p-3">
                <p class="text-xs text-text-muted"><i class="fas fa-info-circle text-blue-500 mr-1"></i>Los cambios se guardarán inmediatamente.</p>
            </div>
        </form>
        
        <!-- Botones pegados al fondo -->
        <div class="flex gap-3 flex-shrink-0 p-6 border-t border-gray-200 bg-gray-50">
            <button type="submit" onclick="savePlan()" class="flex-1 bg-gradient-to-r from-primary to-purple-600 text-white py-2 px-4 rounded-lg hover:shadow-lg transition font-semibold">Guardar Cambios</button>
            <button type="button" class="flex-1 bg-gray-300 text-gray-800 py-2 px-4 rounded-lg hover:bg-gray-400 transition font-semibold" onclick="closeModal(event)">Cancelar</button>
        </div>
    </div>
    </div>

</div>

<!-- Estilos para toggle checkbox -->
<style>
    .toggle-checkbox {
        appearance: none;
        width: 3.5rem;
        height: 1.75rem;
        background-color: #c6b3dc;
        border-radius: 9999px;
        cursor: pointer;
        position: relative;
        transition: background-color 0.3s ease;
    }
    .toggle-checkbox:checked {
        background-color: #8d67b9;
    }
    .toggle-checkbox:before {
        content: '';
        position: absolute;
        width: 1.25rem;
        height: 1.25rem;
        border-radius: 9999px;
        background-color: white;
        top: 0.25rem;
        left: 0.25rem;
        transition: transform 0.3s ease;
    }
    .toggle-checkbox:checked:before {
        transform: translateX(1.75rem);
    }
</style>
