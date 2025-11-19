@extends('layouts.admin')

@section('admin-title', 'Gestión de Biblioteca')
@section('admin-subtitle', 'Administra los recursos educativos y de bienestar')

@section('admin-content')
<!-- KPIs -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
    <div class="glassmorphism-card p-6 rounded-2xl shadow-lg bg-gradient-to-br from-slate-900 to-slate-800">
        <h3 class="text-sm text-white/70 font-semibold mb-2">📚 Recursos Totales</h3>
        <p class="text-3xl font-bold text-white">{{ $totalRecursos }}</p>
    </div>
    <div class="glassmorphism-card p-6 rounded-2xl shadow-lg bg-gradient-to-br from-blue-900 to-blue-800">
        <h3 class="text-sm text-white/70 font-semibold mb-2">📂 Tipos de Contenido</h3>
        <p class="text-lg font-bold text-blue-300">{{ ucfirst($tipoMasPopular) }}</p>
    </div>
    <div class="glassmorphism-card p-6 rounded-2xl shadow-lg bg-gradient-to-br from-purple-900 to-purple-800">
        <h3 class="text-sm text-white/70 font-semibold mb-2">✍️ Autores Contribuyentes</h3>
        <p class="text-3xl font-bold text-purple-300">{{ $recursos->pluck('autor')->unique()->count() }}</p>
    </div>
</div>

<!-- Búsqueda y Botón -->
<div class="flex gap-4 mb-6">
    <input type="text" id="searchRecursos" placeholder="Buscar recursos..." class="form-input flex-1 rounded-lg border border-secondary">
    <button onclick="openModal('add-recurso')" class="bg-primary text-white py-2 px-6 rounded-lg hover:bg-primary-light transition font-semibold whitespace-nowrap">
        <i class="fas fa-plus mr-2"></i> Nuevo Recurso
    </button>
</div>

<!-- Recursos Grid -->
<div id="recursosGrid" class="grid md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
    @forelse($recursos as $recurso)
    <div class="glassmorphism-card rounded-2xl overflow-hidden shadow-lg hover:shadow-xl transition group cursor-pointer" onclick="openModal('add-recurso', {id: {{ $recurso->id_recurso }}, titulo: '{{ addslashes($recurso->titulo) }}', tipo: '{{ $recurso->tipo }}', autor: '{{ addslashes($recurso->autor) }}', enlace: '{{ $recurso->enlace }}', desc: '{{ addslashes($recurso->descripcion ?? '') }}'})">
        <div class="w-full h-48 bg-gradient-to-br from-primary/20 to-purple-200/20 flex items-center justify-center">
            <i class="fas fa-book text-primary text-4xl opacity-30"></i>
        </div>
        <div class="p-4">
            <h3 class="font-semibold text-text-dark mb-2 line-clamp-2">{{ $recurso->titulo }}</h3>
            <p class="text-text-muted text-sm mb-3 line-clamp-2">{{ $recurso->descripcion ?? 'Sin descripción' }}</p>
            <div class="flex justify-between items-center mb-4">
                <span class="bg-primary/20 text-primary text-xs font-semibold px-2 py-1 rounded-full">{{ ucfirst($recurso->tipo) }}</span>
                <span class="text-text-muted text-xs">Por {{ $recurso->autor }}</span>
            </div>
            <div class="flex gap-2">
                <button class="flex-1 bg-primary text-white py-2 rounded hover:bg-primary-light transition text-sm font-semibold" onclick="event.stopPropagation(); openModal('add-recurso', {id: {{ $recurso->id_recurso }}, titulo: '{{ addslashes($recurso->titulo) }}', tipo: '{{ $recurso->tipo }}', autor: '{{ addslashes($recurso->autor) }}', enlace: '{{ $recurso->enlace }}', desc: '{{ addslashes($recurso->descripcion ?? '') }}'})">
                    <i class="fas fa-edit mr-1"></i> Editar
                </button>
                <button class="flex-1 bg-red-100 text-red-600 py-2 rounded hover:bg-red-600 hover:text-white transition text-sm font-semibold" onclick="event.stopPropagation(); eliminarRecurso({{ $recurso->id_recurso }})">
                    <i class="fas fa-trash"></i>
                </button>
            </div>
        </div>
    </div>
    @empty
    <div class="col-span-3 text-center py-12">
        <p class="text-text-muted mb-4">No hay recursos aún</p>
        <button onclick="openModal('add-recurso')" class="bg-primary text-white py-2 px-6 rounded-lg hover:bg-primary-light transition">
            Crear primer recurso
        </button>
    </div>
    @endforelse
</div>

<!-- Estadísticas -->
<div class="grid md:grid-cols-2 gap-6">
    <div class="glassmorphism-card p-6 rounded-2xl shadow-lg bg-gradient-to-br from-blue-100 to-blue-50">
        <h3 class="font-semibold text-text-dark mb-4 flex items-center gap-2">
            <i class="fas fa-tags text-primary"></i> Tipos de Contenido
        </h3>
        <ul class="space-y-3">
            @php
                $tipos = [
                    'articulo' => '📰 Artículos',
                    'video' => '🎥 Videos',
                    'documento' => '📄 Documentos',
                    'audio' => '🎧 Audio'
                ];
                $tiposData = $recursos->groupBy('tipo')->map->count()->sortDesc();
            @endphp
            @forelse($tiposData as $tipo => $count)
            <li class="flex justify-between items-center p-3 bg-white/50 rounded-lg">
                <span class="text-text-dark font-medium">{{ $tipos[$tipo] ?? ucfirst($tipo) }}</span>
                <span class="bg-primary/20 text-primary px-3 py-1 rounded-full text-sm font-bold">{{ $count }}</span>
            </li>
            @empty
            <li class="text-text-muted text-sm">Sin tipos de contenido aún</li>
            @endforelse
        </ul>
    </div>
    
    <div class="glassmorphism-card p-6 rounded-2xl shadow-lg bg-gradient-to-br from-green-100 to-green-50">
        <h3 class="font-semibold text-text-dark mb-4 flex items-center gap-2">
            <i class="fas fa-fire text-orange-500"></i> Recursos Recientes
        </h3>
        <ul class="space-y-3">
            @forelse($recursos->sortByDesc('fecha_creacion')->take(3) as $recurso)
            <li class="p-3 bg-white/50 rounded-lg border-l-4 border-orange-500">
                <p class="font-semibold text-text-dark line-clamp-1">{{ $recurso->titulo }}</p>
                <p class="text-text-muted text-sm">Por {{ $recurso->autor }}</p>
            </li>
            @empty
            <li class="text-text-muted text-sm">Sin recursos aún</li>
            @endforelse
        </ul>
    </div>
</div>

<!-- Últimos Cambios -->
<div class="mt-8 glassmorphism-card p-6 rounded-2xl shadow-lg bg-gradient-to-br from-orange-100 to-orange-50">
    <h3 class="font-semibold text-text-dark mb-4 flex items-center gap-2">
        <i class="fas fa-history text-orange-500"></i> Últimos Cambios
    </h3>
    <ul class="space-y-3 max-h-64 overflow-y-auto">
        @forelse($recursos->sortByDesc('fecha_creacion')->take(5) as $recurso)
        <li class="flex justify-between items-center p-3 border-l-4 border-primary bg-white/50 rounded-lg hover:bg-white/75 transition">
            <div>
                <p class="font-semibold text-text-dark">{{ $recurso->titulo }}</p>
                <p class="text-text-muted text-sm">{{ ucfirst($recurso->tipo) }} por {{ $recurso->autor }}</p>
            </div>
            <span class="text-primary font-semibold text-sm">{{ \Carbon\Carbon::parse($recurso->fecha_creacion)->diffForHumans() ?? 'Hoy' }}</span>
        </li>
        @empty
        <li class="text-text-muted text-sm">Sin cambios aún</li>
        @endforelse
    </ul>
</div>

@endsection
