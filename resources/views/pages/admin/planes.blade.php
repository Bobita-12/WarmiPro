@extends('layouts.admin')

@section('admin-title', 'Gestión de Planes')
@section('admin-subtitle', 'Administra los planes de suscripción')

@section('admin-content')
<!-- KPIs -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
    <div class="glassmorphism-card p-6 rounded-2xl shadow-lg bg-gradient-to-br from-slate-900 to-slate-800">
        <h3 class="text-sm text-white/70 font-semibold mb-2">👥 Suscriptores Totales</h3>
        <p class="text-3xl font-bold text-white">{{ $totalSuscriptores }}</p>
    </div>
    <div class="glassmorphism-card p-6 rounded-2xl shadow-lg bg-gradient-to-br from-green-900 to-green-800">
        <h3 class="text-sm text-white/70 font-semibold mb-2">💰 Ingresos MRC</h3>
        <p class="text-3xl font-bold text-green-300">S/ {{ number_format($ingresosMRC, 2) }}</p>
    </div>
    <div class="glassmorphism-card p-6 rounded-2xl shadow-lg bg-gradient-to-br from-blue-900 to-blue-800">
        <h3 class="text-sm text-white/70 font-semibold mb-2">📈 Tasa de Renovación</h3>
        <p class="text-3xl font-bold text-blue-300">{{ $tasaRenovacion }}%</p>
    </div>
</div>

<!-- Planes -->
<h3 class="text-xl font-semibold text-text-dark mb-6">Planes de Suscripción</h3>
<div class="grid md:grid-cols-3 gap-6 mb-8">
    @foreach($planes as $plan)
    <div class="glassmorphism-card p-6 rounded-2xl shadow-lg hover:shadow-xl transition cursor-pointer @if($loop->index === 0) bg-gradient-to-br from-gray-100 to-gray-50 @elseif($loop->index === 1) bg-gradient-to-br from-blue-100 to-blue-50 @else bg-gradient-to-br from-purple-100 to-purple-50 @endif" onclick="openModal('edit-plan', {id: {{ $plan->id_plan }}, nombre: '{{ addslashes($plan->nombre) }}', precio: {{ $plan->precio ?? 0 }}, desc: '{{ addslashes($plan->descripcion ?? '') }}', duracion: {{ $plan->duracion_meses ?? 0 }}})">
        <h4 class="text-xl font-bold text-text-dark mb-2">{{ $plan->nombre }}</h4>
        <p class="text-2xl font-bold text-primary mb-4">
            @if($plan->precio > 0)
                S/ {{ number_format($plan->precio, 2) }}/mes
            @else
                Gratis
            @endif
        </p>
        <p class="text-sm text-text-muted mb-4">{{ $plan->contarSuscriptores() }} suscriptoras</p>
        <p class="text-sm text-text-dark mb-6">{{ $plan->descripcion ?? 'Sin descripción' }}</p>
        <button class="w-full bg-primary text-white hover:bg-primary-light py-2 rounded transition text-sm font-semibold">
            <i class="fas fa-edit mr-1"></i> Editar
        </button>
    </div>
    @endforeach
</div>

<!-- Estadísticas de Planes -->
<div class="grid md:grid-cols-2 gap-6 mb-8">
    <div class="glassmorphism-card p-6 rounded-2xl shadow-lg bg-gradient-to-br from-indigo-100 to-indigo-50">
        <h3 class="font-semibold text-text-dark mb-4 flex items-center gap-2">
            <i class="fas fa-users text-primary"></i> Distribución de Suscriptores
        </h3>
        <div class="space-y-3">
            @php
                $colors = ['text-gray-600', 'text-blue-600', 'text-primary'];
                $bgColors = ['bg-gray-500', 'bg-blue-500', 'bg-primary'];
            @endphp
            @foreach($planes as $plan)
            @php
                $suscriptores = $plan->contarSuscriptores();
                $porcentaje = $totalSuscriptores > 0 ? ($suscriptores / $totalSuscriptores * 100) : 0;
            @endphp
            <div>
                <div class="flex justify-between mb-1">
                    <span class="text-sm font-semibold text-text-dark">{{ $plan->nombre }}</span>
                    <span class="text-sm font-bold {{ $colors[$loop->index] ?? 'text-text-dark' }}">{{ $suscriptores }} ({{ number_format($porcentaje, 0) }}%)</span>
                </div>
                <div class="w-full bg-gray-200 rounded-full h-2">
                    <div class="{{ $bgColors[$loop->index] ?? 'bg-gray-500' }} h-2 rounded-full" style="width: {{ $porcentaje }}%"></div>
                </div>
            </div>
            @endforeach
        </div>
    </div>

    <div class="glassmorphism-card p-6 rounded-2xl shadow-lg bg-gradient-to-br from-green-100 to-green-50">
        <h3 class="font-semibold text-text-dark mb-4 flex items-center gap-2">
            <i class="fas fa-chart-line text-green-600"></i> Ingresos por Plan
        </h3>
        <ul class="space-y-3">
            @foreach($planes as $plan)
            <li class="flex justify-between items-center p-3 bg-white/50 rounded-lg">
                <span class="text-text-dark font-medium">{{ $plan->nombre }}</span>
                <span class="text-text-dark font-bold">S/ {{ number_format($plan->calcularIngresos(), 2) }}</span>
            </li>
            @endforeach
        </ul>
    </div>
</div>

<!-- Historial de Cambios -->
<div class="glassmorphism-card p-6 rounded-2xl shadow-lg bg-gradient-to-br from-orange-100 to-orange-50">
    <h3 class="font-semibold text-text-dark mb-4 flex items-center gap-2">
        <i class="fas fa-history text-orange-500"></i> Historial de Cambios
    </h3>
    <ul class="space-y-3 max-h-64 overflow-y-auto">
        <li class="flex justify-between items-center p-3 border-l-4 border-primary bg-white/50 rounded-lg hover:bg-white/75 transition">
            <div>
                <p class="font-semibold text-text-dark">Sistema inicializado</p>
                <p class="text-text-muted text-sm">Planes cargados desde base de datos</p>
            </div>
            <span class="text-primary font-semibold text-sm">Hoy</span>
        </li>
    </ul>
</div>
@endsection
