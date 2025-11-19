@extends('layouts.app')

@section('content')
<!-- Hero Section -->
<section class="relative h-96 bg-gradient-to-r from-primary/90 to-primary-light/80 flex items-center justify-center overflow-hidden">
    <div class="absolute inset-0 opacity-20">
        <svg class="w-full h-full" viewBox="0 0 1200 400">
            <defs>
                <pattern id="dots" x="0" y="0" width="40" height="40" patternUnits="userSpaceOnUse">
                    <circle cx="20" cy="20" r="2" fill="white"/>
                </pattern>
            </defs>
            <rect width="1200" height="400" fill="url(#dots)"/>
        </svg>
    </div>
    
    <div class="relative text-center text-white px-4">
        <h1 class="text-5xl md:text-6xl font-bold mb-4 font-serif">Nuestros Eventos</h1>
        <p class="text-xl md:text-2xl font-light">Conecta, aprende y empodera tu vida</p>
    </div>
</section>

<!-- Próximos Eventos -->
<section class="py-20 px-4 bg-background-light">
    <div class="max-w-7xl mx-auto">
        <div class="text-center mb-16">
            <h2 class="text-4xl md:text-5xl font-bold font-serif text-text-dark mb-4">
                Próximos Eventos
            </h2>
            <p class="text-text-muted text-lg">Únete a nuestras actividades y sé parte del cambio</p>
        </div>

        <div class="grid md:grid-cols-3 gap-8">
            @foreach($proximosEventos as $evento)
            <div class="group" style="animation-delay: {{ $evento['delay'] }}">
                <div class="bg-white rounded-xl overflow-hidden shadow-lg hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-2">
                    <!-- Fecha -->
                    <div class="bg-gradient-to-r from-primary to-primary-light p-6 text-white flex items-end justify-center h-32">
                        <div class="text-center">
                            <div class="text-5xl font-bold font-serif">{{ $evento['day'] }}</div>
                            <div class="text-lg font-light">{{ $evento['month'] }}</div>
                        </div>
                    </div>

                    <!-- Contenido -->
                    <div class="p-6">
                        <h3 class="text-xl font-bold text-text-dark mb-3">{{ $evento['title'] }}</h3>
                        <p class="text-text-muted mb-6 line-clamp-3">{{ $evento['description'] }}</p>
                        
                        <button 
                            onclick="document.getElementById('{{ $evento['modal_id'] }}').classList.remove('hidden')"
                            class="w-full bg-primary text-white py-3 rounded-lg font-semibold hover:bg-primary-light transition-colors duration-300"
                        >
                            Más Información
                        </button>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Revive Nuestros Eventos -->
<section class="py-20 px-4 bg-white">
    <div class="max-w-7xl mx-auto">
        <div class="text-center mb-16">
            <h2 class="text-4xl md:text-5xl font-bold font-serif text-text-dark mb-4">
                Revive Nuestros Eventos
            </h2>
            <p class="text-text-muted text-lg">Momentos especiales que hemos compartido juntas</p>
        </div>

        <div class="grid md:grid-cols-3 gap-8">
            @foreach($eventosPasados as $evento)
            <div class="group" style="animation-delay: {{ $evento['delay'] }}">
                <div class="relative overflow-hidden rounded-xl h-64 shadow-lg hover:shadow-2xl transition-all duration-300">
                    <!-- Imagen -->
                    <img 
                        src="{{ $evento['image'] }}" 
                        alt="{{ $evento['title'] }}"
                        class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-300"
                    >
                    
                    <!-- Overlay -->
                    <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/40 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex flex-col justify-end p-6">
                        <div class="text-white">
                            <p class="text-sm font-light mb-2">{{ $evento['date'] }}</p>
                            <h3 class="text-xl font-bold mb-2">{{ $evento['title'] }}</h3>
                            <p class="text-sm font-light line-clamp-2">{{ $evento['description'] }}</p>
                        </div>
                    </div>

                    <!-- Badge de fecha (visible siempre) -->
                    <div class="absolute top-4 right-4 bg-primary text-white px-4 py-2 rounded-full text-sm font-semibold">
                        {{ $evento['date'] }}
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Modales -->
<!-- Modal: Inscripción Taller -->
<div id="inscripcion-taller" class="hidden fixed inset-0 bg-black/50 flex items-center justify-center z-50 p-4">
    <div class="bg-white rounded-xl shadow-2xl max-w-md w-full animate-scale-in">
        <div class="bg-gradient-to-r from-primary to-primary-light text-white p-6 flex justify-between items-center">
            <h3 class="text-2xl font-bold font-serif">Taller de Defensa Emocional</h3>
            <button onclick="document.getElementById('inscripcion-taller').classList.add('hidden')" class="text-2xl hover:text-secondary">×</button>
        </div>
        
        <form class="p-6 space-y-4">
            <div>
                <label class="block text-text-dark font-semibold mb-2">Nombre Completo</label>
                <input type="text" placeholder="Tu nombre" class="w-full border-2 border-gray-300 rounded-lg p-3 focus:border-primary focus:outline-none">
            </div>
            <div>
                <label class="block text-text-dark font-semibold mb-2">Correo Electrónico</label>
                <input type="email" placeholder="tu@email.com" class="w-full border-2 border-gray-300 rounded-lg p-3 focus:border-primary focus:outline-none">
            </div>
            <div>
                <label class="block text-text-dark font-semibold mb-2">Teléfono</label>
                <input type="tel" placeholder="9 12345678" class="w-full border-2 border-gray-300 rounded-lg p-3 focus:border-primary focus:outline-none">
            </div>
            <div>
                <label class="block text-text-dark font-semibold mb-2">¿Por qué deseas asistir?</label>
                <textarea placeholder="Cuéntanos..." rows="3" class="w-full border-2 border-gray-300 rounded-lg p-3 focus:border-primary focus:outline-none"></textarea>
            </div>
            <button type="submit" class="w-full bg-primary text-white py-3 rounded-lg font-semibold hover:bg-primary-light transition-colors duration-300">
                Inscribirse
            </button>
        </form>
    </div>
</div>

<!-- Modal: Información Lanzamiento -->
<div id="info-lanzamiento" class="hidden fixed inset-0 bg-black/50 flex items-center justify-center z-50 p-4">
    <div class="bg-white rounded-xl shadow-2xl max-w-2xl w-full animate-scale-in">
        <div class="bg-gradient-to-r from-primary to-primary-light text-white p-6 flex justify-between items-center">
            <h3 class="text-2xl font-bold font-serif">Lanzamiento en Comunidades Rurales</h3>
            <button onclick="document.getElementById('info-lanzamiento').classList.add('hidden')" class="text-2xl hover:text-secondary">×</button>
        </div>
        
        <div class="p-6 space-y-4">
            <div>
                <h4 class="text-lg font-bold text-primary mb-2">📍 Ubicación</h4>
                <p class="text-text-muted">Comunidades participantes en Ica, Perú</p>
            </div>
            <div>
                <h4 class="text-lg font-bold text-primary mb-2">🗓️ Fecha y Hora</h4>
                <p class="text-text-muted">23 de Septiembre, 2025 | 10:00 AM</p>
            </div>
            <div>
                <h4 class="text-lg font-bold text-primary mb-2">📋 Descripción</h4>
                <p class="text-text-muted">Llevamos WARMI 360 a nuevas comunidades para ampliar nuestro impacto y alcance. Compartiremos nuestros programas y cómo pueden beneficiarse las mujeres locales.</p>
            </div>
            <div>
                <h4 class="text-lg font-bold text-primary mb-2">🎯 ¿Quién puede asistir?</h4>
                <p class="text-text-muted">Líderes comunitarias, mujeres interesadas y organizaciones locales.</p>
            </div>
            <button 
                onclick="document.getElementById('info-lanzamiento').classList.add('hidden')"
                class="w-full bg-primary text-white py-3 rounded-lg font-semibold hover:bg-primary-light transition-colors duration-300"
            >
                Cerrar
            </button>
        </div>
    </div>
</div>

<!-- Modal: Inscripción Webinar -->
<div id="inscripcion-webinar" class="hidden fixed inset-0 bg-black/50 flex items-center justify-center z-50 p-4">
    <div class="bg-white rounded-xl shadow-2xl max-w-md w-full animate-scale-in">
        <div class="bg-gradient-to-r from-primary to-primary-light text-white p-6 flex justify-between items-center">
            <h3 class="text-2xl font-bold font-serif">Webinar: Finanzas para Emprendedoras</h3>
            <button onclick="document.getElementById('inscripcion-webinar').classList.add('hidden')" class="text-2xl hover:text-secondary">×</button>
        </div>
        
        <form class="p-6 space-y-4">
            <div class="bg-secondary/10 border-l-4 border-primary p-4 rounded">
                <p class="text-sm text-text-muted">
                    <strong>En línea (Virtual)</strong> - Recibirás el enlace de Zoom después de registrarte
                </p>
            </div>
            <div>
                <label class="block text-text-dark font-semibold mb-2">Nombre Completo</label>
                <input type="text" placeholder="Tu nombre" class="w-full border-2 border-gray-300 rounded-lg p-3 focus:border-primary focus:outline-none">
            </div>
            <div>
                <label class="block text-text-dark font-semibold mb-2">Correo Electrónico</label>
                <input type="email" placeholder="tu@email.com" class="w-full border-2 border-gray-300 rounded-lg p-3 focus:border-primary focus:outline-none">
            </div>
            <div>
                <label class="block text-text-dark font-semibold mb-2">Experiencia en negocios</label>
                <select class="w-full border-2 border-gray-300 rounded-lg p-3 focus:border-primary focus:outline-none">
                    <option>Selecciona una opción</option>
                    <option>Principiante</option>
                    <option>Intermedio</option>
                    <option>Avanzado</option>
                </select>
            </div>
            <button type="submit" class="w-full bg-primary text-white py-3 rounded-lg font-semibold hover:bg-primary-light transition-colors duration-300">
                Registrarse en Webinar
            </button>
        </form>
    </div>
</div>

<!-- Script para cerrar modales al hacer click fuera -->
<script>
document.querySelectorAll('[id$="-taller"], [id$="-lanzamiento"], [id$="-webinar"]').forEach(modal => {
    modal.addEventListener('click', function(e) {
        if (e.target === this) {
            this.classList.add('hidden');
        }
    });
});
</script>

<style>
@keyframes scale-in {
    from {
        opacity: 0;
        transform: scale(0.95);
    }
    to {
        opacity: 1;
        transform: scale(1);
    }
}

.animate-scale-in {
    animation: scale-in 0.3s ease-out;
}
</style>
@endsection
