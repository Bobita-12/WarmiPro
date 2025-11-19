@extends('layouts.app')

@section('title', 'Inicio | WARMI 360')

@section('content')
<main>
    <!-- Hero Section -->
    <section class="hero-background-image text-white pt-40 pb-32 md:pt-48 md:pb-40 overflow-hidden">
        <div class="container mx-auto px-6 hero-content">
            <div class="max-w-3xl mx-auto text-center">
                <h1 class="text-4xl md:text-6xl font-serif font-bold leading-tight mb-4 reveal">Tu seguridad, tu voz, tu comunidad.</h1>
                <p class="text-lg md:text-xl text-white/90 mb-8 reveal" style="transition-delay: 0.2s;">WARMI 360 es una app creada por y para mujeres peruanas. Conecta, protege y empodera.</p>
                <a href="#que-es" class="bg-secondary text-text-dark py-3 px-8 rounded-full font-bold text-lg hover:bg-primary-light transition duration-300 shadow-lg inline-block reveal" style="transition-delay: 0.4s;">Descubre cómo funciona</a>
            </div>
        </div>
    </section>

    <!-- ¿Qué es WARMI 360? -->
    <section id="que-es" class="py-24 bg-cover bg-center bg-fixed" style="background-image: linear-gradient(135deg, rgba(141, 103, 185, 0.85) 0%, rgba(198, 179, 220, 0.8) 100%), url('{{ asset('img/manos.jpeg') }}');">
        <div class="container mx-auto px-6 section-image-left md:flex">
            <div class="image-container w-full md:w-1/2 reveal">
                <img src="{{ asset('img/warmilogo.png') }}" alt="Logo WARMI 360" class="rounded-2xl w-full max-w-[18rem]">
            </div>
            <div class="text-container w-full md:w-1/2 md:pl-8 reveal" style="transition-delay: 0.2s;">
                <h2 class="text-3xl md:text-4xl font-serif font-bold text-white mb-6 text-center md:text-left">¿Qué es WARMI 360?</h2>
                <p class="text-white/90 leading-relaxed mb-4 text-justify">
                    WARMI 360 es una plataforma digital diseñada para fortalecer el bienestar, la seguridad emocional y la protección de mujeres peruanas. 
                </p>
                <p class="text-white/90 leading-relaxed text-justify">
                    A través de un ecosistema que integra tecnología, cultura y sororidad, ofrecemos herramientas accesibles y empáticas para el autocuidado, la conexión con redes de apoyo y la gestión de situaciones de riesgo. Nuestro diseño modular se adapta a diversos contextos, priorizando siempre tu privacidad, usabilidad y experiencia.
                </p>
            </div>
        </div>
    </section>

    <!-- ¿Quiénes Somos? -->
    <section id="quienes-somos" class="py-24 bg-white">
        <div class="container mx-auto px-6">
            <div class="text-center mb-16">
                <h2 class="text-3xl md:text-4xl font-serif font-bold text-text-dark mb-2 reveal">Conoce al Equipo Detrás de WARMI 360</h2>
                <p class="text-lg text-text-muted max-w-2xl mx-auto reveal" style="transition-delay: 0.2s;">Creando un futuro más seguro y empoderado para la mujer peruana.</p>
            </div>
            <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-8">
                @foreach($team as $member)
                <div class="team-member text-center reveal" style="transition-delay: {{ $member['delay'] }};">
                    <img src="{{ $member['image'] }}" alt="{{ $member['name'] }}" class="w-32 h-32 rounded-full mx-auto mb-4 shadow-lg object-cover">
                    <h4 class="font-bold text-lg text-text-dark">{{ $member['name'] }}</h4>
                    <p class="text-text-muted text-sm">{{ $member['role'] }}</p>
                    <button class="text-sm text-primary hover:underline mt-2">Ver descripción</button>
                    <p class="description text-sm text-text-muted mt-2">{{ $member['description'] }}</p>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Servicios / Pilares Section -->
    <section id="servicios" class="py-24 bg-cover bg-center bg-fixed" style="background-image: linear-gradient(135deg, rgba(227, 217, 237, 0.95) 0%, rgba(170, 141, 202, 0.92) 100%), url('{{ asset('img/manos.jpeg') }}');">
        <div class="container mx-auto px-6">
            <div class="text-center mb-16">
                <h2 class="text-3xl md:text-4xl font-serif font-bold text-text-dark mb-2 reveal">Nuestros Pilares de Protección</h2>
                <p class="text-lg text-text-muted max-w-3xl mx-auto reveal" style="transition-delay: 0.2s;">Funcionalidades clave diseñadas para tu seguridad y empoderamiento.</p>
            </div>
            <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-8">
                <div class="glassmorphism-card p-8 rounded-2xl text-center card-hover reveal" style="transition-delay: 0.3s;">
                    <i class="fas fa-bell fa-3x text-primary mb-6"></i>
                    <h3 class="font-bold text-xl mb-2 text-text-dark">Botón de Emergencia</h3>
                    <p class="text-text-muted text-sm">Envía alertas con tu ubicación a contactos de confianza y centros de ayuda.</p>
                </div>
                <div class="glassmorphism-card p-8 rounded-2xl text-center card-hover reveal" style="transition-delay: 0.5s;">
                    <i class="fas fa-map-marked-alt fa-3x text-primary mb-6"></i>
                    <h3 class="font-bold text-xl mb-2 text-text-dark">Mapa Seguro</h3>
                    <p class="text-text-muted text-sm">Identifica zonas seguras y rutas recomendadas en tiempo real.</p>
                </div>
                <div class="glassmorphism-card p-8 rounded-2xl text-center card-hover reveal" style="transition-delay: 0.7s;">
                    <i class="fas fa-book-open fa-3x text-primary mb-6"></i>
                    <h3 class="font-bold text-xl mb-2 text-text-dark">Educación Integral</h3>
                    <p class="text-text-muted text-sm">Accede a contenidos sobre derechos, salud emocional y empoderamiento.</p>
                </div>
                <div class="glassmorphism-card p-8 rounded-2xl text-center card-hover reveal" style="transition-delay: 0.9s;">
                    <i class="fas fa-users fa-3x text-primary mb-6"></i>
                    <h3 class="font-bold text-xl mb-2 text-text-dark">Comunidad Activa</h3>
                    <p class="text-text-muted text-sm">Conecta con otras mujeres, comparte experiencias y recibe apoyo.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Tienda Dijes Section -->
    <section id="tienda" class="py-24 bg-cover bg-center bg-fixed" style="background-image: linear-gradient(135deg, rgba(255, 255, 255, 0.96) 0%, rgba(227, 217, 237, 0.93) 100%), url('{{ asset('img/manos.jpeg') }}');">
        <div class="container mx-auto px-6">
            <div class="text-center mb-16">
                <h2 class="text-3xl md:text-4xl font-serif font-bold text-text-dark mb-2 reveal">Nuestros Artículos Inteligentes</h2>
                <p class="text-lg text-text-muted max-w-2xl mx-auto reveal" style="transition-delay: 0.2s;">Seguridad y estilo en una sola pieza. Elige el diseño que resuena contigo.</p>
            </div>
            <div class="grid md:grid-cols-3 gap-8">
                <div class="glassmorphism-card rounded-2xl shadow-lg card-hover overflow-hidden reveal" style="transition-delay: 0.3s;">
                    <img src="{{ asset('img/Llavero.jpeg') }}" alt="Llavero" class="w-full h-64 object-cover">
                    <div class="p-6 text-center">
                        <h3 class="font-bold text-xl mb-2 text-text-dark">Llavero</h3>
                        <p class="text-text-muted text-sm mb-4">Inspirado en la energía femenina y los ciclos de la naturaleza.</p>
                        <p class="text-2xl font-serif font-bold text-primary">S/ 50.00</p>
                        <a href="#" class="mt-4 inline-block bg-primary text-white py-2 px-6 rounded-full font-semibold hover:bg-primary-light transition">Añadir al Carrito</a>
                    </div>
                </div>
                <div class="glassmorphism-card rounded-2xl shadow-lg card-hover overflow-hidden reveal" style="transition-delay: 0.5s;">
                    <img src="{{ asset('img/Collar.jpeg') }}" alt="Collar" class="w-full h-64 object-cover">
                    <div class="p-6 text-center">
                        <h3 class="font-bold text-xl mb-2 text-text-dark">Collar</h3>
                        <p class="text-text-muted text-sm mb-4">Un símbolo de fuerza, energía y el poder de renacer cada día.</p>
                        <p class="text-2xl font-serif font-bold text-primary">S/ 80.00</p>
                        <a href="#" class="mt-4 inline-block bg-primary text-white py-2 px-6 rounded-full font-semibold hover:bg-primary-light transition">Añadir al Carrito</a>
                    </div>
                </div>
                <div class="glassmorphism-card rounded-2xl shadow-lg card-hover overflow-hidden reveal" style="transition-delay: 0.7s;">
                    <img src="{{ asset('img/Gancho.jpeg') }}" alt="Ganchito de cabello" class="w-full h-64 object-cover">
                    <div class="p-6 text-center">
                        <h3 class="font-bold text-xl mb-2 text-text-dark">Ganchito de cabello</h3>
                        <p class="text-text-muted text-sm mb-4">Representa el arraigo, la estabilidad y la conexión con nuestras raíces.</p>
                        <p class="text-2xl font-serif font-bold text-primary">S/ 30.00</p>
                        <a href="#" class="mt-4 inline-block bg-primary text-white py-2 px-6 rounded-full font-semibold hover:bg-primary-light transition">Añadir al Carrito</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Conoce a Luna Section -->
    <section id="luna-demo" class="py-24 bg-cover bg-center bg-fixed" style="background-image: linear-gradient(135deg, rgba(76, 53, 88, 0.92) 0%, rgba(141, 103, 185, 0.88) 100%), url('{{ asset('img/manos.jpeg') }}');">
        <div class="container mx-auto px-6 section-image-right md:flex">
            <div class="text-container w-full md:w-1/2 md:pr-8 reveal text-center md:text-left">
                <h2 class="text-3xl md:text-4xl font-serif font-bold mb-4 text-white">Conoce a Luna, tu Asistente Personal</h2>
                <p class="text-lg text-white/90 mb-6">Luna no es solo un chatbot, es tu compañera de bienestar. Está diseñada para escucharte, ofrecerte recursos de autocuidado y conectarte con la ayuda que necesitas, siempre con empatía.</p>
                <a href="#" onclick="toggleChatbot(); return false;" class="bg-secondary text-text-dark py-3 px-8 rounded-full font-semibold hover:bg-primary-light transition inline-block">Habla con Luna</a>
            </div>
            <div class="image-container w-full md:w-1/2 reveal" style="transition-delay: 0.3s;">
                <div class="glassmorphism-card-dark p-6 rounded-2xl shadow-xl">
                    <div class="h-96 flex flex-col space-y-4 overflow-y-auto p-4 bg-primary-light/10 rounded-lg" id="chat-simulation">
                        <div class="chat-bubble flex justify-start mb-3 visible" style="transition-delay: 1s;">
                            <div class="bg-secondary text-text-dark p-3 rounded-lg max-w-xs shadow-md">Hola, soy Luna. ¿Cómo te sientes hoy?</div>
                        </div>
                        <div class="chat-bubble flex justify-end mb-3 visible" style="transition-delay: 2.5s;">
                            <div class="bg-primary text-white p-3 rounded-lg max-w-xs shadow-md">Me siento un poco ansiosa...</div>
                        </div>
                        <div class="chat-bubble flex justify-start mb-3 visible" style="transition-delay: 4s;">
                            <div class="bg-secondary text-text-dark p-3 rounded-lg max-w-xs shadow-md">Entiendo. A veces ayuda respirar profundo. ¿Te gustaría probar un ejercicio de respiración guiada?</div>
                        </div>
                        <div class="chat-bubble flex justify-end mb-3 visible" style="transition-delay: 2.5s;">
                            <div class="bg-primary text-white p-3 rounded-lg max-w-xs shadow-md">Si porfavor</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Planes Section -->
    <section id="planes" class="py-24 bg-cover bg-center bg-fixed" style="background-image: linear-gradient(135deg, rgba(227, 217, 237, 0.93) 0%, rgba(170, 141, 202, 0.9) 100%), url('{{ asset('img/manos.jpeg') }}');">
        <div class="container mx-auto px-6">
            <div class="text-center mb-16">
                <h2 class="text-3xl md:text-4xl font-serif font-bold text-text-dark mb-2 reveal">Elige tu Plan WARMI 360</h2>
                <p class="text-lg text-text-muted max-w-2xl mx-auto reveal" style="transition-delay: 0.2s;">Accede a los beneficios y activa todas las funcionalidades de tu dije.</p>
            </div>
            <div class="grid md:grid-cols-3 gap-8 items-center justify-center">
                @foreach($plans as $plan)
                <div class="plan-card {{ $plan['recommended'] ? 'recommended' : '' }} glassmorphism-card p-8 rounded-2xl shadow-lg border-2 w-full max-w-sm reveal mx-auto md:mx-0" style="transition-delay: {{ $plan['delay'] }};">
                    @if($plan['recommended'])
                    <div class="text-center mb-4">
                        <span class="bg-primary text-white text-xs font-bold px-4 py-1 rounded-full uppercase">Recomendado</span>
                    </div>
                    @endif
                    <h3 class="text-2xl font-bold font-serif text-text-dark mb-2">{{ $plan['name'] }}</h3>
                    <p class="text-3xl font-bold text-primary font-serif mb-4">{{ $plan['price'] }} <span class="text-lg font-sans text-text-dark/60">/ mes</span></p>
                    <ul class="space-y-3 text-text-dark/80 mb-8">
                        @foreach($plan['features'] as $feature)
                        <li class="flex items-center {{ $feature['disabled'] ? 'text-gray-400' : '' }}">
                            @if($feature['disabled'])
                            <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"></path></svg>
                            <span class="line-through">{{ $feature['text'] }}</span>
                            @else
                            <svg class="w-5 h-5 text-primary-light mr-2" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path></svg>
                            <span>{{ $feature['text'] }}</span>
                            @endif
                        </li>
                        @endforeach
                    </ul>
                    <a href="#" class="w-full text-center {{ $plan['recommended'] ? 'bg-primary text-white' : 'bg-secondary text-text-dark' }} py-3 px-6 rounded-full font-semibold hover:opacity-90 transition block">{{ $plan['button'] }}</a>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Eventos Section -->
    <section id="eventos" class="py-24 bg-white">
        <div class="container mx-auto px-6">
            <div class="text-center mb-16">
                <h2 class="text-3xl md:text-4xl font-serif font-bold text-text-dark mb-2 reveal">Próximos Eventos</h2>
                <p class="text-lg text-text-muted max-w-3xl mx-auto reveal" style="transition-delay: 0.2s;">Únete a nuestras actividades y fortalece tu red de apoyo.</p>
            </div>
            <div class="max-w-4xl mx-auto space-y-6">
                @foreach($events as $event)
                <div class="bg-white rounded-2xl shadow-lg p-8 flex items-center card-hover reveal" style="transition-delay: {{ $event['delay'] }};">
                    <div class="flex-shrink-0 bg-primary text-white rounded-xl p-6 text-center mr-8 min-w-fit">
                        <span class="block text-4xl font-bold font-serif">{{ $event['day'] }}</span>
                        <span class="block text-sm uppercase font-semibold">{{ $event['month'] }}</span>
                    </div>
                    <div class="flex-grow">
                        <h3 class="font-bold text-2xl text-text-dark mb-2">{{ $event['title'] }}</h3>
                        <p class="text-text-muted text-lg">{{ $event['description'] }}</p>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Testimonios Section -->
    <section id="testimonios" class="py-24 bg-cover bg-center bg-fixed" style="background-image: linear-gradient(135deg, rgba(227, 217, 237, 0.94) 0%, rgba(227, 217, 237, 0.92) 100%), url('{{ asset('img/manos.jpeg') }}');">
        <div class="container mx-auto px-6">
            <h2 class="text-3xl md:text-4xl font-serif font-bold text-text-dark mb-12 reveal text-center">Voces de Nuestra Comunidad</h2>
            <div class="grid md:grid-cols-2 gap-12 max-w-4xl mx-auto">
                @foreach($testimonials as $testimonial)
                <blockquote class="bg-white rounded-2xl shadow-lg p-8 reveal" style="transition-delay: {{ $testimonial['delay'] }};">
                    <i class="fas fa-quote-left fa-2x text-text-dark mb-4 opacity-30"></i>
                    <p class="text-lg text-text-dark italic mb-4 font-serif">{{ $testimonial['text'] }}</p>
                    <cite class="font-semibold text-text-muted">{{ $testimonial['author'] }}</cite>
                </blockquote>
                @endforeach
            </div>
        </div>
    </section>
</main>
@endsection
