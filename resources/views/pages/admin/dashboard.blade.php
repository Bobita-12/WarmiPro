@extends('layouts.admin')

@section('admin-title', 'Dashboard')
@section('admin-subtitle', 'Resumen de tu plataforma')

@section('admin-content')
<!-- Hero Section -->
<div class="cta-gradient-bg text-white rounded-2xl p-8 md:p-12 mb-8 reveal pt-8">
    <h1 class="text-3xl md:text-4xl font-serif font-bold mb-2">Panel de Administración</h1>
    <p class="text-lg text-white/80">Bienvenida, Admin. Gestiona el contenido y la comunidad.</p>
</div>

<!-- KPIs -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
    <div class="glassmorphism-card bg-white p-6 rounded-2xl shadow-lg">
        <div class="flex justify-between items-start">
            <div>
                <p class="text-text-muted text-sm font-semibold mb-2">Usuarias Registradas</p>
                <h3 class="text-3xl font-bold text-text-dark" data-target="1250">0</h3>
            </div>
            <div class="bg-primary/20 p-3 rounded-lg">
                <i class="fas fa-users text-primary text-xl"></i>
            </div>
        </div>
        <p class="text-text-muted text-xs mt-2">↑ 12% del mes pasado</p>
    </div>
    
    <div class="glassmorphism-card bg-white p-6 rounded-2xl shadow-lg">
        <div class="flex justify-between items-start">
            <div>
                <p class="text-text-muted text-sm font-semibold mb-2">Ingresos Totales</p>
                <h3 class="text-3xl font-bold text-text-dark">S/ <span data-target="45230">0</span></h3>
            </div>
            <div class="bg-green-200/50 p-3 rounded-lg">
                <i class="fas fa-dollar-sign text-green-600 text-xl"></i>
            </div>
        </div>
        <p class="text-text-muted text-xs mt-2">↑ 8% del mes pasado</p>
    </div>
    
    <div class="glassmorphism-card bg-white p-6 rounded-2xl shadow-lg">
        <div class="flex justify-between items-start">
            <div>
                <p class="text-text-muted text-sm font-semibold mb-2">Eventos Próximos</p>
                <h3 class="text-3xl font-bold text-text-dark" data-target="8">0</h3>
            </div>
            <div class="bg-orange-200/50 p-3 rounded-lg">
                <i class="fas fa-calendar text-orange-600 text-xl"></i>
            </div>
        </div>
        <p class="text-text-muted text-xs mt-2">Este mes</p>
    </div>
</div>

<!-- Acciones Rápidas y Gráfico -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-6">
    <!-- Acciones Rápidas -->
    <div class="glassmorphism-card bg-white p-6 rounded-2xl shadow-lg">
        <h3 class="text-lg font-semibold text-text-dark mb-4">Acciones Rápidas</h3>
        <div class="space-y-3">
            <a href="{{ route('admin.usuarios') }}" class="block w-full bg-primary text-white py-2 px-4 rounded-lg hover:bg-primary-light transition text-center text-sm font-semibold">
                <i class="fas fa-user-plus mr-2"></i> Nueva Usuaria
            </a>
            <a href="{{ route('admin.productos') }}" class="block w-full bg-secondary text-white py-2 px-4 rounded-lg hover:bg-primary transition text-center text-sm font-semibold">
                <i class="fas fa-plus mr-2"></i> Nuevo Producto
            </a>
            <a href="{{ route('admin.eventos') }}" class="block w-full bg-orange-500 text-white py-2 px-4 rounded-lg hover:bg-orange-600 transition text-center text-sm font-semibold">
                <i class="fas fa-calendar-plus mr-2"></i> Nuevo Evento
            </a>
        </div>
    </div>
    
    <!-- Gráfico -->
    <div class="md:col-span-2 glassmorphism-card bg-white p-6 rounded-2xl shadow-lg">
        <h3 class="text-lg font-semibold text-text-dark mb-4">Ingresos Mensuales</h3>
        <div class="h-64 flex items-end justify-around gap-2">
            <div class="flex-1 bg-gradient-to-t from-primary to-primary-light rounded-t-lg" style="height: 60%"></div>
            <div class="flex-1 bg-gradient-to-t from-primary to-primary-light rounded-t-lg" style="height: 75%"></div>
            <div class="flex-1 bg-gradient-to-t from-primary to-primary-light rounded-t-lg" style="height: 85%"></div>
            <div class="flex-1 bg-gradient-to-t from-primary to-primary-light rounded-t-lg" style="height: 70%"></div>
            <div class="flex-1 bg-gradient-to-t from-primary to-primary-light rounded-t-lg" style="height: 90%"></div>
            <div class="flex-1 bg-gradient-to-t from-primary to-primary-light rounded-t-lg" style="height: 82%"></div>
        </div>
        <div class="grid grid-cols-6 gap-2 mt-4 text-center text-xs text-text-muted">
            <span>Ene</span>
            <span>Feb</span>
            <span>Mar</span>
            <span>Abr</span>
            <span>May</span>
            <span>Jun</span>
        </div>
    </div>
</div>

<!-- Alertas y Actividad Reciente -->
<div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-8">
    <!-- Alertas -->
    <div class="glassmorphism-card bg-white p-6 rounded-2xl shadow-lg">
        <h3 class="text-lg font-semibold text-text-dark mb-4">Alertas Importantes</h3>
        <div class="space-y-3">
            <div class="flex gap-3 p-3 bg-yellow-100/50 rounded-lg border border-yellow-200">
                <i class="fas fa-exclamation-circle text-yellow-600 mt-1"></i>
                <div>
                    <p class="font-semibold text-text-dark text-sm">Stock bajo</p>
                    <p class="text-text-muted text-xs">3 productos con stock menor a 10</p>
                </div>
            </div>
            <div class="flex gap-3 p-3 bg-blue-100/50 rounded-lg border border-blue-200">
                <i class="fas fa-info-circle text-blue-600 mt-1"></i>
                <div>
                    <p class="font-semibold text-text-dark text-sm">Nuevo feedback</p>
                    <p class="text-text-muted text-xs">5 nuevos comentarios de usuarias</p>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Actividad Reciente -->
    <div class="glassmorphism-card bg-white p-6 rounded-2xl shadow-lg">
        <h3 class="text-lg font-semibold text-text-dark mb-4">Actividad Reciente</h3>
        <ul class="space-y-3 text-sm">
            <li class="flex gap-2 text-text-muted border-l-4 border-primary pl-3">
                <span class="text-primary font-semibold">12:45</span>
                <span>María García se registró</span>
            </li>
            <li class="flex gap-2 text-text-muted border-l-4 border-green-500 pl-3">
                <span class="text-green-600 font-semibold">11:30</span>
                <span>Nuevo pago de S/ 99.99</span>
            </li>
            <li class="flex gap-2 text-text-muted border-l-4 border-orange-500 pl-3">
                <span class="text-orange-600 font-semibold">10:15</span>
                <span>Evento "Taller de Defensa" confirmado</span>
            </li>
            <li class="flex gap-2 text-text-muted border-l-4 border-red-500 pl-3">
                <span class="text-red-600 font-semibold">09:00</span>
                <span>Cuenta de Laura Mendez desactivada</span>
            </li>
        </ul>
    </div>
</div>

<script>
    // Animación de contadores
    function animateCounter(el) {
        const target = +el.getAttribute('data-target');
        const duration = 1500;
        const stepTime = 20;
        const steps = duration / stepTime;
        const increment = target / steps;
        let current = 0;

        const timer = setInterval(() => {
            current += increment;
            if (current >= target) {
                el.textContent = target.toLocaleString('es-ES');
                clearInterval(timer);
            } else {
                el.textContent = Math.floor(current).toLocaleString('es-ES');
            }
        }, stepTime);
    }

    document.querySelectorAll('[data-target]').forEach(el => {
        animateCounter(el);
    });
</script>
@endsection
