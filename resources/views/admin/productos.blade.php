@extends('layouts.admin')

@section('admin-content')
<div class="w-full">
    <!-- KPI Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
        <div class="bg-gradient-to-br from-primary-light to-primary text-white rounded-2xl p-6 shadow-lg">
            <div class="flex justify-between items-center">
                <div>
                    <p class="text-sm font-semibold opacity-90">Productos Totales</p>
                    <p class="text-4xl font-bold mt-2" id="totalProductos">0</p>
                </div>
                <i class="fas fa-box text-5xl opacity-30"></i>
            </div>
        </div>

        <div class="bg-gradient-to-br from-orange-400 to-orange-600 text-white rounded-2xl p-6 shadow-lg">
            <div class="flex justify-between items-center">
                <div>
                    <p class="text-sm font-semibold opacity-90">Stock bajo (<10)</p>
                    <p class="text-4xl font-bold mt-2" id="stockBajo">0</p>
                </div>
                <i class="fas fa-exclamation-triangle text-5xl opacity-30"></i>
            </div>
        </div>

        <div class="bg-gradient-to-br from-green-400 to-green-600 text-white rounded-2xl p-6 shadow-lg">
            <div class="flex justify-between items-center">
                <div>
                    <p class="text-sm font-semibold opacity-90">Ventas Este Mes</p>
                    <p class="text-4xl font-bold mt-2" id="ventasEsteMes">0</p>
                </div>
                <i class="fas fa-chart-line text-5xl opacity-30"></i>
            </div>
        </div>
    </div>

    <!-- Contenedor Principal -->
    <div class="grid grid-cols-1 lg:grid-cols-4 gap-6">
        <!-- Productos - 3 columnas -->
        <div class="lg:col-span-3">
            <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
                <!-- Header con búsqueda y botón -->
                <div class="bg-gradient-to-r from-primary-light to-primary p-6 text-white flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                    <h2 class="text-xl font-bold">Productos</h2>
                    <div class="flex flex-col md:flex-row gap-3 w-full md:w-auto">
                        <input type="text" id="searchProductos" placeholder="Buscar productos..." 
                            class="flex-1 md:flex-none md:w-64 px-4 py-2 rounded-lg border-0 text-text-dark placeholder-text-muted focus:outline-none focus:ring-2 focus:ring-white">
                        <button onclick="nuevoProducto()" 
                            class="bg-white text-primary px-4 py-2 rounded-lg font-semibold hover:bg-background-light transition flex items-center justify-center gap-2 whitespace-nowrap">
                            <i class="fas fa-plus"></i> Nuevo Producto
                        </button>
                    </div>
                </div>

                <!-- Grid de Productos en Tarjetas -->
                <div class="p-6">
                    <div id="productosContainer" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                        <!-- Los productos se cargarán aquí -->
                    </div>
                    <div id="noProductos" class="col-span-3 text-center py-12 text-text-muted">
                        No hay productos. ¡Crea uno nuevo!
                    </div>
                </div>
            </div>
        </div>

        <!-- Categorías - 1 columna -->
        <div>
            <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
                <!-- Header -->
                <div class="bg-gradient-to-r from-green-400 to-green-600 p-6 text-white flex items-center justify-between">
                    <h2 class="text-lg font-bold">Categorías</h2>
                    <button onclick="abrirModalCategoria()" 
                        class="bg-white text-green-600 w-8 h-8 rounded-full flex items-center justify-center hover:bg-background-light transition font-bold text-lg">
                        +
                    </button>
                </div>

                <!-- Lista de categorías -->
                <div id="categoriasContainer" class="p-4 space-y-2 max-h-96 overflow-y-auto">
                    <!-- Las categorías se cargarán aquí -->
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Producto -->
<div id="modalProducto" class="modal-backdrop">
    <div class="modal-content bg-white rounded-3xl shadow-2xl max-w-2xl">
        <button onclick="cerrarModalProducto()" class="modal-close-btn">
            <i class="fas fa-times"></i>
        </button>
        
        <div class="bg-gradient-to-r from-primary-light to-primary text-white p-6 rounded-t-3xl">
            <h2 class="text-2xl font-bold" id="modalProductoTitle">Nuevo Producto</h2>
        </div>

        <form id="formProducto" class="p-6 space-y-4">
            <input type="hidden" id="productoId">
            
            <!-- Indicador de modo edición -->
            <div id="modoEdicionIndicador" class="hidden bg-blue-50 border-l-4 border-blue-500 p-3 rounded">
                <p class="text-sm text-blue-700 font-semibold">
                    <i class="fas fa-edit mr-2"></i>Modo edición - Los cambios se aplicarán al producto existente
                </p>
            </div>

            <div>
                <label class="block text-sm font-semibold text-text-dark mb-2">Nombre *</label>
                <input type="text" id="productoNombre" required class="form-input w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary">
            </div>

            <div>
                <label class="block text-sm font-semibold text-text-dark mb-2">Descripción</label>
                <textarea id="productoDescripcion" class="form-input w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary" rows="3"></textarea>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-semibold text-text-dark mb-2">Precio *</label>
                    <input type="number" id="productoPrecio" step="0.01" min="0" required class="form-input w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-text-dark mb-2">Stock *</label>
                    <input type="number" id="productoStock" min="0" required class="form-input w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary">
                </div>
            </div>

            <div>
                <label class="block text-sm font-semibold text-text-dark mb-2">Categoría *</label>
                <select id="productoCategoria" required class="form-input w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary">
                    <option value="">Selecciona una categoría</option>
                </select>
            </div>

            <div>
                <label class="block text-sm font-semibold text-text-dark mb-2">Imagen</label>
                <div class="flex items-center gap-3">
                    <input type="file" id="productoImagen" accept="image/*" class="flex-1 px-4 py-2 border border-gray-300 rounded-lg text-sm">
                    <img id="imagenPreview" src="" alt="preview" class="w-16 h-16 rounded-lg object-cover hidden">
                </div>
                <small class="text-text-muted">JPG, PNG o GIF (máx 2MB)</small>
            </div>

            <div>
                <label class="block text-sm font-semibold text-text-dark mb-2">Estado</label>
                <select id="productoEstado" required class="form-input w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary">
                    <option value="1">Activo</option>
                    <option value="2">Inactivo</option>
                    <option value="3">Agotado</option>
                </select>
            </div>

            <div class="flex gap-3 pt-4">
                <button type="button" onclick="cerrarModalProducto()" class="flex-1 px-4 py-2 text-text-dark border-2 border-secondary rounded-lg hover:bg-background-light transition font-semibold">Cancelar</button>
                <button type="submit" class="flex-1 px-4 py-2 bg-primary text-white rounded-lg hover:bg-primary-light transition font-semibold">Guardar</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Categoría -->
<div id="modalCategoria" class="modal-backdrop">
    <div class="modal-content bg-white rounded-3xl shadow-2xl max-w-md">
        <button onclick="cerrarModalCategoria()" class="modal-close-btn">
            <i class="fas fa-times"></i>
        </button>
        
        <div class="bg-gradient-to-r from-green-400 to-green-600 text-white p-6 rounded-t-3xl">
            <h2 class="text-2xl font-bold">Nueva Categoría</h2>
        </div>

        <form id="formCategoria" class="p-6 space-y-4">
            <div>
                <label class="block text-sm font-semibold text-text-dark mb-2">Nombre de la Categoría *</label>
                <input type="text" id="categoriaNombre" required class="form-input w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-600">
            </div>

            <div>
                <label class="block text-sm font-semibold text-text-dark mb-2">Descripción</label>
                <textarea id="categoriaDescripcion" class="form-input w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-600" rows="2"></textarea>
            </div>

            <div class="flex gap-3 pt-4">
                <button type="button" onclick="cerrarModalCategoria()" class="flex-1 px-4 py-2 text-text-dark border-2 border-secondary rounded-lg hover:bg-background-light transition font-semibold">Cancelar</button>
                <button type="submit" class="flex-1 px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition font-semibold">Crear</button>
            </div>
        </form>
    </div>
</div>

<!-- Toast Notifications -->
<div id="toastContainer" class="fixed bottom-4 right-4 z-50 space-y-2"></div>

<script>
let productoActual = null;
let categoriasDisponibles = [];

document.addEventListener('DOMContentLoaded', function() {
    cargarProductos();
    cargarCategorias();

    document.getElementById('searchProductos').addEventListener('input', function(e) {
        filtrarProductos(e.target.value);
    });

    // Manejo del formulario de productos
    document.getElementById('formProducto').addEventListener('submit', guardarProducto);
    
    // Manejo del formulario de categorías
    document.getElementById('formCategoria').addEventListener('submit', guardarCategoria);

    // Preview de imagen
    document.getElementById('productoImagen').addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(event) {
                document.getElementById('imagenPreview').src = event.target.result;
                document.getElementById('imagenPreview').classList.remove('hidden');
            };
            reader.readAsDataURL(file);
        }
    });
});

async function cargarProductos() {
    try {
        console.log('Iniciando cargarProductos()');
        const url = '{{ route("admin.productos") }}';
        console.log('URL de fetch:', url);
        
        const response = await fetch(url, {
            method: 'GET',
            headers: {
                'Accept': 'application/json',
                'Content-Type': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            }
        });
        
        console.log('Respuesta recibida. Status:', response.status);
        console.log('Headers:', response.headers);
        
        if (!response.ok) {
            const errorText = await response.text();
            console.error('Error response:', errorText);
            throw new Error(`HTTP Error: ${response.status} - ${errorText.substring(0, 100)}`);
        }
        
        const contentType = response.headers.get('content-type');
        console.log('Content-Type:', contentType);
        
        const data = await response.json();
        console.log('Datos parseados:', data);
        
        document.getElementById('totalProductos').textContent = data.productos.length;
        document.getElementById('stockBajo').textContent = data.productos.filter(p => p.stock < 10).length;
        document.getElementById('ventasEsteMes').textContent = data.ventasEsteMes || 0;

        mostrarProductos(data.productos);
    } catch (error) {
        console.error('Error completo:', error);
        mostrarToast('Error al cargar productos: ' + error.message, 'error');
    }
}

function mostrarProductos(productos) {
    const container = document.getElementById('productosContainer');
    const noProductos = document.getElementById('noProductos');
    
    if (productos.length === 0) {
        container.innerHTML = '';
        noProductos.style.display = 'block';
        return;
    }

    noProductos.style.display = 'none';
    container.innerHTML = productos.map(producto => {
        const imageUrl = producto.imagen ? `/storage/${producto.imagen}` : null;
        const estadoColor = producto.id_estado == 1 ? 'green' : producto.id_estado == 2 ? 'gray' : 'red';
        const estadoTexto = producto.id_estado == 1 ? 'Activo' : producto.id_estado == 2 ? 'Inactivo' : 'Agotado';
        
        return `
            <div class="bg-white rounded-2xl shadow-md hover:shadow-xl transition overflow-hidden border border-gray-200" data-producto-id="${producto.id_producto}">
                <!-- Imagen del Producto -->
                <div class="relative w-full h-40 bg-gradient-to-br from-primary-light via-secondary to-background-light flex items-center justify-center overflow-hidden">
                    ${imageUrl ? `<img src="${imageUrl}" alt="${producto.nombre}" class="w-full h-full object-cover">` : `<i class="fas fa-box text-5xl text-white opacity-50"></i>`}
                    <span class="absolute top-2 right-2 bg-${estadoColor}-500 text-white text-xs font-bold px-3 py-1 rounded-full">${estadoTexto}</span>
                </div>
                
                <div class="p-4">
                    <h3 class="font-bold text-text-dark text-lg mb-2 truncate">${producto.nombre}</h3>
                    <p class="text-text-muted text-sm mb-3 line-clamp-2">${producto.descripcion || 'Sin descripción'}</p>
                    
                    <div class="flex justify-between items-center mb-3 flex-wrap gap-2">
                        <span class="text-xl font-bold text-primary">S/ ${parseFloat(producto.precio).toFixed(2)}</span>
                        <span class="bg-blue-100 text-blue-800 text-xs font-semibold px-2 py-1 rounded-full">Stock: ${producto.stock}</span>
                    </div>

                    <div class="flex gap-2">
                        <button onclick="editarProducto(${producto.id_producto})" class="flex-1 bg-primary text-white px-3 py-2 rounded-lg hover:bg-primary-light transition font-semibold text-sm flex items-center justify-center gap-1">
                            <i class="fas fa-edit"></i> Editar
                        </button>
                        <button onclick="eliminarProducto(${producto.id_producto})" class="flex-1 bg-red-500 text-white px-3 py-2 rounded-lg hover:bg-red-700 transition font-semibold text-sm flex items-center justify-center gap-1">
                            <i class="fas fa-trash"></i> Eliminar
                        </button>
                    </div>
                </div>
            </div>
        `;
    }).join('');
}

function filtrarProductos(busqueda) {
    const contenedor = document.getElementById('productosContainer');
    const cards = contenedor.querySelectorAll('[data-producto-id]');
    const noProductos = document.getElementById('noProductos');
    let hayResultados = false;

    cards.forEach(card => {
        const texto = card.textContent.toLowerCase();
        const mostrar = texto.includes(busqueda.toLowerCase());
        card.style.display = mostrar ? '' : 'none';
        if (mostrar) hayResultados = true;
    });

    noProductos.style.display = hayResultados ? 'none' : 'block';
}

async function cargarCategorias() {
    try {
        console.log('Iniciando cargarCategorias()');
        const url = '{{ route("admin.productos") }}';
        console.log('URL de fetch:', url);
        
        const response = await fetch(url, {
            method: 'GET',
            headers: {
                'Accept': 'application/json',
                'Content-Type': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            }
        });
        
        console.log('Respuesta recibida. Status:', response.status);
        
        if (!response.ok) {
            const errorText = await response.text();
            console.error('Error response:', errorText);
            throw new Error(`HTTP Error: ${response.status} - ${errorText.substring(0, 100)}`);
        }
        
        const data = await response.json();
        console.log('Categorías obtenidas:', data.categorias);
        
        categoriasDisponibles = data.categorias;
        
        const select = document.getElementById('productoCategoria');
        select.innerHTML = '<option value="">Selecciona una categoría</option>' + 
            data.categorias.map(cat => `<option value="${cat.id_categoria}">${cat.nombre}</option>`).join('');

        mostrarCategorias(data.categorias);
    } catch (error) {
        console.error('Error en cargarCategorias:', error);
        mostrarToast('Error al cargar categorías: ' + error.message, 'error');
    }
}

function mostrarCategorias(categorias) {
    const container = document.getElementById('categoriasContainer');
    
    if (categorias.length === 0) {
        container.innerHTML = '<p class="text-center text-text-muted text-sm py-4">No hay categorías</p>';
        return;
    }

    container.innerHTML = categorias.map(cat => `
        <div class="flex items-center justify-between bg-gradient-to-r from-green-50 to-green-100 rounded-lg p-3 hover:shadow-md transition" data-categoria-id="${cat.id_categoria}">
            <div class="flex-1">
                <span class="font-semibold text-text-dark block">${cat.nombre}</span>
                ${cat.descripcion ? `<small class="text-text-muted">${cat.descripcion}</small>` : ''}
            </div>
            <button onclick="eliminarCategoria(${cat.id_categoria})" class="ml-2 text-red-600 hover:text-red-800 font-bold text-lg" title="Eliminar">✕</button>
        </div>
    `).join('');
}

function nuevoProducto() {
    // Resetear estado para modo creación
    productoActual = null;
    document.getElementById('formProducto').reset();
    document.getElementById('productoId').value = '';
    document.getElementById('imagenPreview').classList.add('hidden');
    abrirModalProducto();
}

function abrirModalProducto() {
    const modoEdicionIndicador = document.getElementById('modoEdicionIndicador');
    
    if (!productoActual) {
        // Modo creación
        document.getElementById('productoId').value = '';
        document.getElementById('modalProductoTitle').textContent = '✨ Nuevo Producto';
        document.getElementById('formProducto').reset();
        document.getElementById('imagenPreview').classList.add('hidden');
        document.querySelector('button[type="submit"]').innerHTML = '<i class="fas fa-plus mr-2"></i>Crear Producto';
        document.querySelector('button[type="submit"]').className = 'flex-1 px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition font-semibold';
        modoEdicionIndicador.classList.add('hidden');
    } else {
        // Modo edición
        document.getElementById('modalProductoTitle').innerHTML = '✏️ Editar Producto';
        document.querySelector('button[type="submit"]').innerHTML = '<i class="fas fa-save mr-2"></i>Guardar Cambios';
        document.querySelector('button[type="submit"]').className = 'flex-1 px-4 py-2 bg-primary text-white rounded-lg hover:bg-primary-light transition font-semibold';
        modoEdicionIndicador.classList.remove('hidden');
    }
    
    document.getElementById('modalProducto').classList.add('visible');
    document.getElementById('modalProducto').querySelector('.modal-content').classList.add('visible');
}

function cerrarModalProducto() {
    document.getElementById('modalProducto').classList.remove('visible');
    document.getElementById('modalProducto').querySelector('.modal-content').classList.remove('visible');
    // Resetear estado
    productoActual = null;
    document.getElementById('modoEdicionIndicador').classList.add('hidden');
}

function abrirModalCategoria() {
    document.getElementById('formCategoria').reset();
    document.getElementById('modalCategoria').classList.add('visible');
    document.getElementById('modalCategoria').querySelector('.modal-content').classList.add('visible');
}

function cerrarModalCategoria() {
    document.getElementById('modalCategoria').classList.remove('visible');
    document.getElementById('modalCategoria').querySelector('.modal-content').classList.remove('visible');
}

async function editarProducto(id) {
    try {
        console.log('Cargando producto con ID:', id);
        
        const response = await fetch(`{{ route("admin.productos.show", ":id") }}`.replace(':id', id), {
            headers: {
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            }
        });

        console.log('Response status:', response.status);
        
        if (!response.ok) {
            const errorData = await response.json();
            throw new Error(errorData.error || 'Error al cargar el producto');
        }
        
        const producto = await response.json();
        console.log('Producto cargado:', producto);
        
        // Guardar datos actuales para comparación
        productoActual = producto;
        
        // Rellenar el formulario con los datos actuales
        document.getElementById('productoId').value = id;
        document.getElementById('productoNombre').value = producto.nombre || '';
        document.getElementById('productoDescripcion').value = producto.descripcion || '';
        document.getElementById('productoPrecio').value = producto.precio || '';
        document.getElementById('productoStock').value = producto.stock || '';
        document.getElementById('productoCategoria').value = producto.id_categoria || '';
        document.getElementById('productoEstado').value = producto.id_estado || '';

        // Mostrar imagen actual con información
        if (producto.imagen) {
            const imagenPreview = document.getElementById('imagenPreview');
            imagenPreview.src = `/storage/${producto.imagen}`;
            imagenPreview.classList.remove('hidden');
            console.log('Imagen actual:', producto.imagen);
        } else {
            document.getElementById('imagenPreview').classList.add('hidden');
        }

        // Abrir modal en modo edición
        abrirModalProducto();
        
        // Mostrar notificación de carga exitosa
        console.log('✓ Producto cargado correctamente para edición');
        
    } catch (error) {
        console.error('Error al editar producto:', error);
        mostrarToast('Error: ' + error.message, 'error');
    }
}

async function guardarProducto(event) {
    event.preventDefault();

    const id = document.getElementById('productoId').value;
    const isEdicion = !!id;
    
    // Validaciones
    const nombre = document.getElementById('productoNombre').value.trim();
    const categoria = document.getElementById('productoCategoria').value;
    const precio = document.getElementById('productoPrecio').value;
    const stock = document.getElementById('productoStock').value;
    
    if (!nombre) {
        mostrarToast('El nombre del producto es obligatorio', 'error');
        return;
    }
    
    if (!categoria) {
        mostrarToast('Debes seleccionar una categoría', 'error');
        return;
    }
    
    if (!precio || precio <= 0) {
        mostrarToast('El precio debe ser mayor a 0', 'error');
        return;
    }
    
    if (!stock || stock < 0) {
        mostrarToast('El stock no puede ser negativo', 'error');
        return;
    }

    const formData = new FormData();
    formData.append('nombre', nombre);
    formData.append('descripcion', document.getElementById('productoDescripcion').value);
    formData.append('precio', precio);
    formData.append('stock', stock);
    formData.append('id_categoria', categoria);
    formData.append('id_estado', document.getElementById('productoEstado').value);
    
    const imagenFile = document.getElementById('productoImagen').files[0];
    if (imagenFile) {
        // Validar tipo de archivo
        const tiposPermitidos = ['image/jpeg', 'image/png', 'image/gif', 'image/svg+xml'];
        if (!tiposPermitidos.includes(imagenFile.type)) {
            mostrarToast('Solo se permiten imágenes (JPG, PNG, GIF, SVG)', 'error');
            return;
        }
        // Validar tamaño (máx 2MB)
        if (imagenFile.size > 2 * 1024 * 1024) {
            mostrarToast('La imagen no debe superar 2MB', 'error');
            return;
        }
        formData.append('imagen', imagenFile);
    }

    try {
        const url = isEdicion 
            ? `{{ route('admin.productos.update', ':id') }}`.replace(':id', id)
            : '{{ route("admin.productos.store") }}';

        if (isEdicion) {
            formData.append('_method', 'PUT');
        }

        formData.append('_token', document.querySelector('meta[name="csrf-token"]').content);

        console.log('Guardando producto... Modo:', isEdicion ? 'EDICIÓN' : 'CREACIÓN');
        
        const response = await fetch(url, {
            method: 'POST',
            body: formData
        });

        console.log('Response status:', response.status);
        const data = await response.json();

        if (!response.ok) {
            throw new Error(data.error || data.message || 'Error al guardar');
        }

        const accion = isEdicion ? 'actualizado' : 'creado';
        console.log('✓ Producto ' + accion + ' exitosamente');
        mostrarToast(data.message || `Producto ${accion} exitosamente`, 'success');
        
        cerrarModalProducto();
        cargarProductos();
    } catch (error) {
        console.error('Error al guardar producto:', error);
        mostrarToast('Error: ' + error.message, 'error');
    }
}

async function eliminarProducto(id) {
    if (!confirm('¿Estás seguro de que deseas eliminar este producto?')) return;

    try {
        const response = await fetch(`{{ route('admin.productos.destroy', ':id') }}`.replace(':id', id), {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            }
        });

        const data = await response.json();

        if (!response.ok) {
            throw new Error(data.error || data.message || 'Error al eliminar');
        }

        mostrarToast(data.message, 'success');
        cargarProductos();
    } catch (error) {
        console.error('Error:', error);
        mostrarToast('Error: ' + error.message, 'error');
    }
}

async function guardarCategoria(event) {
    event.preventDefault();

    const nombre = document.getElementById('categoriaNombre').value;
    const descripcion = document.getElementById('categoriaDescripcion').value;

    try {
        const response = await fetch('{{ route("admin.categorias.store") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({ nombre, descripcion })
        });

        const data = await response.json();

        if (!response.ok) {
            throw new Error(data.error || data.message || 'Error al crear');
        }

        mostrarToast(data.message, 'success');
        cerrarModalCategoria();
        cargarCategorias();
        cargarProductos();
    } catch (error) {
        console.error('Error:', error);
        mostrarToast('Error: ' + error.message, 'error');
    }
}

async function eliminarCategoria(id) {
    if (!confirm('¿Estás seguro? No se puede eliminar si tiene productos')) return;

    try {
        const response = await fetch(`{{ route('admin.categorias.destroy', ':id') }}`.replace(':id', id), {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            }
        });

        const data = await response.json();

        if (!response.ok) {
            throw new Error(data.error || data.message || 'Error al eliminar');
        }

        mostrarToast(data.message, 'success');
        cargarCategorias();
        cargarProductos();
    } catch (error) {
        console.error('Error:', error);
        mostrarToast('Error: ' + error.message, 'error');
    }
}

function mostrarToast(mensaje, tipo = 'info') {
    const container = document.getElementById('toastContainer');
    const toast = document.createElement('div');
    
    const bgColor = tipo === 'success' ? 'bg-green-500' : tipo === 'error' ? 'bg-red-500' : 'bg-blue-500';
    const icon = tipo === 'success' ? 'fa-check-circle' : tipo === 'error' ? 'fa-exclamation-circle' : 'fa-info-circle';
    
    toast.className = `${bgColor} text-white px-6 py-3 rounded-lg shadow-lg animate-pulse flex items-center gap-2`;
    toast.innerHTML = `<i class="fas ${icon}"></i> <span>${mensaje}</span>`;
    
    container.appendChild(toast);
    
    setTimeout(() => {
        toast.remove();
    }, 3000);
}
</script>

<style>
    .line-clamp-2 {
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .form-input {
        width: 100%;
        padding: 0.5rem 1rem;
        border: 1px solid #e5e7eb;
        border-radius: 0.5rem;
        font-size: 1rem;
    }

    .form-input:focus {
        outline: none;
        border-color: #8d67b9;
        box-shadow: 0 0 0 3px rgba(141, 103, 185, 0.1);
    }

    @keyframes pulse {
        0%, 100% {
            opacity: 1;
        }
        50% {
            opacity: 0.9;
        }
    }

    .animate-pulse {
        animation: pulse 0.3s ease-in;
    }
</style>

@endsection
