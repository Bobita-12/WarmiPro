@extends('layouts.admin')

@section('admin-title', 'Gestión de Eventos')
@section('admin-subtitle', 'Administra los eventos y talleres')

@section('admin-content')
<!-- KPIs -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
    <div class="bg-white/90 backdrop-blur-sm border-2 border-primary/30 p-6 rounded-2xl shadow-lg">
        <h3 class="text-sm text-text-muted font-semibold mb-2">Total de Eventos</h3>
        <p class="text-3xl font-bold text-primary">{{ $eventos->count() }}</p>
    </div>
    <div class="bg-white/90 backdrop-blur-sm border-2 border-blue-600/30 p-6 rounded-2xl shadow-lg">
        <h3 class="text-sm text-text-muted font-semibold mb-2">Próximos Eventos</h3>
        <p class="text-3xl font-bold text-blue-600">{{ $proximosEventos->count() }}</p>
    </div>
    <div class="bg-white/90 backdrop-blur-sm border-2 border-green-600/30 p-6 rounded-2xl shadow-lg">
        <h3 class="text-sm text-text-muted font-semibold mb-2">Eventos Pasados</h3>
        <p class="text-3xl font-bold text-green-600">{{ $eventosPassados->count() }}</p>
    </div>
</div>

<!-- Búsqueda y Botón -->
<div class="flex gap-4 mb-6">
    <input type="text" placeholder="Buscar eventos..." class="form-input flex-1 rounded-lg border border-secondary">
    <button onclick="openModal('add-evento')" class="bg-primary text-white py-2 px-6 rounded-lg hover:bg-primary-light transition font-semibold whitespace-nowrap">
        <i class="fas fa-calendar-plus mr-2"></i> Nuevo Evento
    </button>
</div>

<!-- Próximos Eventos -->
<h3 class="text-xl font-semibold text-text-dark mb-4">Próximos Eventos</h3>
<div class="space-y-4 mb-8">
    @php
        $proximosEventos = $eventos->filter(fn($e) => \Carbon\Carbon::parse($e->fecha_inicio)->isFuture());
        $eventosPassados = $eventos->filter(fn($e) => \Carbon\Carbon::parse($e->fecha_inicio)->isPast());
    @endphp
    
    @forelse($proximosEventos as $evento)
    <div class="bg-white/90 backdrop-blur-sm p-6 rounded-2xl shadow-lg hover:shadow-xl transition group cursor-pointer" onclick="openModal('add-evento', {id: {{ $evento->id_evento }}, titulo: '{{ $evento->titulo }}', fecha: '{{ $evento->fecha_inicio->format('Y-m-d') }}', hora: '{{ $evento->fecha_inicio->format('H:i') }}', desc: '{{ $evento->descripcion ?? '' }}'})">
        <div class="grid md:grid-cols-5 gap-4 md:items-center">
            <div class="md:col-span-2">
                <h4 class="font-bold text-text-dark text-lg">{{ $evento->titulo }}</h4>
                <p class="text-text-muted text-sm">{{ $evento->descripcion ?? 'Sin descripción' }}</p>
            </div>
            <div class="flex items-center gap-2">
                <i class="fas fa-calendar text-primary"></i>
                <div>
                    <p class="text-text-muted text-xs">Fecha</p>
                    <p class="font-semibold text-text-dark">{{ $evento->fecha_inicio->format('d M Y') }}</p>
                </div>
            </div>
            <div class="flex items-center gap-2">
                <i class="fas fa-clock text-blue-600"></i>
                <div>
                    <p class="text-text-muted text-xs">Hora</p>
                    <p class="font-semibold text-text-dark">{{ $evento->fecha_inicio->format('H:i') }}</p>
                </div>
            </div>
            <div class="flex gap-2">
                <button class="bg-primary text-white py-2 px-4 rounded hover:bg-primary-light transition text-sm font-semibold" onclick="event.stopPropagation(); openModal('add-evento', {id: {{ $evento->id_evento }}, titulo: '{{ $evento->titulo }}', fecha: '{{ $evento->fecha_inicio->format('Y-m-d') }}', hora: '{{ $evento->fecha_inicio->format('H:i') }}', desc: '{{ $evento->descripcion ?? '' }}'})">
                    <i class="fas fa-edit"></i>
                </button>
                <button class="bg-red-100 text-red-600 py-2 px-4 rounded hover:bg-red-600 hover:text-white transition text-sm font-semibold" onclick="event.stopPropagation(); if(confirm('¿Eliminar este evento?')) { fetch('/admin/eventos/{{ $evento->id_evento }}', {method: 'DELETE', headers: {'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content}}).then(() => location.reload()); }">
                    <i class="fas fa-trash"></i>
                </button>
            </div>
        </div>
    </div>
    @empty
    <div class="bg-white/90 backdrop-blur-sm p-6 rounded-2xl text-center text-text-muted">
        <i class="fas fa-calendar-check text-4xl mb-2"></i>
        <p>No hay eventos próximos</p>
    </div>
    @endforelse
</div>

<!-- Eventos Pasados -->
<h3 class="text-xl font-semibold text-text-dark mb-4">Eventos Pasados</h3>
<div class="space-y-4 mb-8">
    @forelse($eventosPassados as $evento)
    <div class="bg-white/90 backdrop-blur-sm p-6 rounded-2xl shadow-lg opacity-75 hover:opacity-90 transition group cursor-pointer" onclick="openModal('add-evento', {id: {{ $evento->id_evento }}, titulo: '{{ $evento->titulo }}', fecha: '{{ $evento->fecha_inicio->format('Y-m-d') }}', hora: '{{ $evento->fecha_inicio->format('H:i') }}', desc: '{{ $evento->descripcion ?? '' }}'})">
        <div class="grid md:grid-cols-5 gap-4 md:items-center">
            <div class="md:col-span-2">
                <h4 class="font-bold text-text-dark text-lg">{{ $evento->titulo }}</h4>
                <p class="text-text-muted text-sm">Evento finalizado</p>
            </div>
            <div class="flex items-center gap-2">
                <i class="fas fa-calendar text-gray-500"></i>
                <div>
                    <p class="text-text-muted text-xs">Fecha</p>
                    <p class="font-semibold text-text-dark">{{ $evento->fecha_inicio->format('d M Y') }}</p>
                </div>
            </div>
            <div class="flex items-center gap-2">
                <i class="fas fa-clock text-gray-500"></i>
                <div>
                    <p class="text-text-muted text-xs">Hora</p>
                    <p class="font-semibold text-text-dark">{{ $evento->fecha_inicio->format('H:i') }}</p>
                </div>
            </div>
            <div class="flex gap-2">
                <button class="bg-text-muted/20 text-text-dark py-2 px-4 rounded hover:bg-text-muted/40 transition text-sm font-semibold" onclick="event.stopPropagation()">
                    <i class="fas fa-eye mr-1"></i> Ver reportes
                </button>
            </div>
        </div>
    </div>
    @empty
    <div class="bg-white/90 backdrop-blur-sm p-6 rounded-2xl text-center text-text-muted">
        <i class="fas fa-history text-4xl mb-2"></i>
        <p>No hay eventos pasados</p>
    </div>
    @endforelse
</div>

<!-- Estadísticas de Eventos -->
<div class="grid md:grid-cols-2 gap-6">
    <div class="glassmorphism-card p-6 rounded-2xl shadow-lg">
        <h3 class="font-semibold text-text-dark mb-4 flex items-center gap-2">
            <i class="fas fa-calendar-check text-primary"></i> Distribución de Eventos
        </h3>
        <ul class="space-y-3">
            <li class="flex justify-between items-center p-3 bg-white/50 rounded-lg">
                <span class="text-text-dark font-medium">Talleres</span>
                <span class="bg-primary/20 text-primary px-3 py-1 rounded-full text-sm font-bold">15</span>
            </li>
            <li class="flex justify-between items-center p-3 bg-white/50 rounded-lg">
                <span class="text-text-dark font-medium">Charlas</span>
                <span class="bg-primary/20 text-primary px-3 py-1 rounded-full text-sm font-bold">8</span>
            </li>
            <li class="flex justify-between items-center p-3 bg-white/50 rounded-lg">
                <span class="text-text-dark font-medium">Webinars</span>
                <span class="bg-primary/20 text-primary px-3 py-1 rounded-full text-sm font-bold">5</span>
            </li>
        </ul>
    </div>

    <div class="glassmorphism-card p-6 rounded-2xl shadow-lg">
        <h3 class="font-semibold text-text-dark mb-4 flex items-center gap-2">
            <i class="fas fa-star text-orange-500"></i> Eventos Mejor Valorados
        </h3>
        <ul class="space-y-3">
            <li class="p-3 bg-white/50 rounded-lg border-l-4 border-orange-500">
                <p class="font-semibold text-text-dark">Taller de Defensa Emocional</p>
                <div class="flex gap-1 mt-1">
                    <i class="fas fa-star text-yellow-400"></i>
                    <i class="fas fa-star text-yellow-400"></i>
                    <i class="fas fa-star text-yellow-400"></i>
                    <i class="fas fa-star text-yellow-400"></i>
                    <i class="fas fa-star text-yellow-400"></i>
                </div>
            </li>
            <li class="p-3 bg-white/50 rounded-lg border-l-4 border-orange-500">
                <p class="font-semibold text-text-dark">Charla: Empoderamiento Femenino</p>
                <div class="flex gap-1 mt-1">
                    <i class="fas fa-star text-yellow-400"></i>
                    <i class="fas fa-star text-yellow-400"></i>
                    <i class="fas fa-star text-yellow-400"></i>
                    <i class="fas fa-star text-yellow-400"></i>
                    <i class="fas fa-star-half-alt text-yellow-400"></i>
                </div>
            </li>
        </ul>
    </div>
</div>
@endsection
