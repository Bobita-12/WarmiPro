@extends('layouts.admin')

@section('admin-title', 'Gestión de Productos')
@section('admin-subtitle', 'Administra los artículos de la tienda')

@section('admin-content')
<!-- KPIs -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
    <div class="glassmorphism-card p-6 rounded-2xl shadow-lg">
        <h3 class="text-sm text-text-muted font-semibold mb-2">Productos Totales</h3>
        <p class="text-3xl font-bold text-text-dark">24</p>
    </div>
    <div class="glassmorphism-card p-6 rounded-2xl shadow-lg">
        <h3 class="text-sm text-text-muted font-semibold mb-2">Stock bajo (&lt;10)</h3>
        <p class="text-3xl font-bold text-red-600">3</p>
    </div>
    <div class="glassmorphism-card p-6 rounded-2xl shadow-lg">
        <h3 class="text-sm text-text-muted font-semibold mb-2">Ventas Este Mes</h3>
        <p class="text-3xl font-bold text-green-600">87</p>
    </div>
</div>

<!-- Búsqueda y Botón -->
<div class="flex gap-4 mb-6">
    <input type="text" placeholder="Buscar productos..." class="form-input flex-1 rounded-lg border border-secondary">
    <button onclick="openModal('add-producto')" class="bg-primary text-white py-2 px-6 rounded-lg hover:bg-primary-light transition font-semibold whitespace-nowrap">
        <i class="fas fa-plus mr-2"></i> Nuevo Producto
    </button>
</div>

<!-- Productos Grid -->
<div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
    @for($i = 1; $i <= 6; $i++)
    <div class="glassmorphism-card rounded-2xl overflow-hidden shadow-lg hover:shadow-xl transition group cursor-pointer" onclick="openModal('add-producto', {id: {{ $i }}, nombre: 'Producto {{ $i }}', precio: 99.99, stock: 15, categoria: 'Accesorios', img: 'https://placehold.co/300x250/8d67b9/FFFFFF', desc: 'Descripción del producto'})">
        <img src="https://placehold.co/300x250/8d67b9/FFFFFF?text=Producto{{ $i }}" alt="Producto" class="w-full h-48 object-cover group-hover:opacity-80 transition">
        <div class="p-4">
            <h3 class="font-semibold text-text-dark mb-2">Producto {{ $i }}</h3>
            <p class="text-text-muted text-sm mb-3 line-clamp-2">Descripción del producto...</p>
            <div class="flex justify-between items-center mb-4">
                <span class="font-bold text-primary text-lg">S/ 99.99</span>
                <span class="bg-green-100 text-green-800 text-xs font-semibold px-2 py-1 rounded-full">Stock: 15</span>
            </div>
            <div class="flex gap-2">
                <button class="flex-1 bg-primary text-white py-2 rounded hover:bg-primary-light transition text-sm font-semibold" onclick="event.stopPropagation(); openModal('add-producto', {id: {{ $i }}, nombre: 'Producto {{ $i }}', precio: 99.99, stock: 15, categoria: 'Accesorios', img: 'https://placehold.co/300x250/8d67b9/FFFFFF', desc: 'Descripción del producto'})">
                    <i class="fas fa-edit mr-1"></i> Editar
                </button>
                <button class="flex-1 bg-red-100 text-red-600 py-2 rounded hover:bg-red-600 hover:text-white transition text-sm font-semibold" onclick="event.stopPropagation()">
                    <i class="fas fa-trash"></i>
                </button>
            </div>
        </div>
    </div>
    @endfor
</div>

<!-- Adicionales -->
<div class="grid md:grid-cols-2 gap-6">
    <div class="glassmorphism-card p-6 rounded-2xl shadow-lg">
        <h3 class="font-semibold text-text-dark mb-4 flex items-center gap-2">
            <i class="fas fa-tags text-primary"></i> Categorías
        </h3>
        <ul class="space-y-3">
            <li class="flex justify-between items-center p-3 bg-white/50 rounded-lg">
                <span class="text-text-dark font-medium">Ropa</span>
                <span class="bg-primary/20 text-primary px-3 py-1 rounded-full text-sm font-bold">8</span>
            </li>
            <li class="flex justify-between items-center p-3 bg-white/50 rounded-lg">
                <span class="text-text-dark font-medium">Accesorios</span>
                <span class="bg-primary/20 text-primary px-3 py-1 rounded-full text-sm font-bold">12</span>
            </li>
            <li class="flex justify-between items-center p-3 bg-white/50 rounded-lg">
                <span class="text-text-dark font-medium">Libros</span>
                <span class="bg-primary/20 text-primary px-3 py-1 rounded-full text-sm font-bold">4</span>
            </li>
        </ul>
    </div>
    
    <div class="glassmorphism-card p-6 rounded-2xl shadow-lg">
        <h3 class="font-semibold text-text-dark mb-4 flex items-center gap-2">
            <i class="fas fa-fire text-orange-500"></i> Productos más vendidos
        </h3>
        <ul class="space-y-3">
            <li class="p-3 bg-white/50 rounded-lg border-l-4 border-orange-500">
                <p class="font-semibold text-text-dark">Llavero WARMI</p>
                <p class="text-text-muted text-sm">45 ventas este mes</p>
            </li>
            <li class="p-3 bg-white/50 rounded-lg border-l-4 border-orange-500">
                <p class="font-semibold text-text-dark">Polera morada</p>
                <p class="text-text-muted text-sm">32 ventas este mes</p>
            </li>
            <li class="p-3 bg-white/50 rounded-lg border-l-4 border-orange-500">
                <p class="font-semibold text-text-dark">Pin feminista</p>
                <p class="text-text-muted text-sm">28 ventas este mes</p>
            </li>
        </ul>
    </div>
</div>

<!-- Pedidos Recientes -->
<div class="mt-8 glassmorphism-card p-6 rounded-2xl shadow-lg">
    <h3 class="font-semibold text-text-dark mb-4 flex items-center gap-2">
        <i class="fas fa-shopping-cart text-primary"></i> Últimos Pedidos
    </h3>
    <div class="space-y-2 max-h-64 overflow-y-auto">
        @for($i = 1; $i <= 5; $i++)
        <div class="flex justify-between items-center p-3 bg-white/50 rounded-lg hover:bg-white/75 transition">
            <div>
                <p class="font-semibold text-text-dark">Pedido #{{ 1000 + $i }}</p>
                <p class="text-text-muted text-sm">María García - 2 productos</p>
            </div>
            <div class="text-right">
                <p class="font-bold text-primary">S/ {{ 99.99 * $i }}</p>
                <span class="bg-green-100 text-green-800 text-xs font-semibold px-2 py-1 rounded-full">Completado</span>
            </div>
        </div>
        @endfor
    </div>
</div>
@endsection
