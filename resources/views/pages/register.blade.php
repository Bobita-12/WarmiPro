@extends('layouts.auth')

@section('title', 'Crear Cuenta | WARMI 360')

@section('content')
<main class="min-h-screen relative overflow-hidden py-12 px-4">
    <!-- Video de fondo -->
    <video autoplay muted loop playsinline class="absolute top-0 left-0 w-full h-full object-cover -z-10">
        <source src="{{ asset('img/VideoMujer.mp4') }}" type="video/mp4">
        Tu navegador no soporta videos en HTML5.
    </video>

    <!-- Overlay oscuro -->
    <div class="absolute top-0 left-0 w-full h-full bg-black/30 -z-10"></div>

    <div class="w-full max-w-4xl mx-auto">
        <div class="bg-white/12 backdrop-blur-lg rounded-3xl shadow-2xl p-8 md:p-10 border border-white/20">
            <!-- Encabezado -->
            <div class="text-center mb-8">
                <div class="flex items-center justify-center gap-3 mb-4">
                    <img src="{{ asset('img/corazonblanco.png') }}" alt="Logo WARMI 360" class="w-16 h-16">
                    <h1 class="text-3xl md:text-4xl font-serif font-bold text-white">Registro de usuaria</h1>
                </div>
                <p class="text-white/90 text-lg">Completa tus datos para crear tu cuenta segura 💜</p>
            </div>

            <!-- Mensajes de error/éxito -->
            @if ($errors->any())
                <div class="bg-red-500/20 border border-red-500 text-red-200 px-4 py-3 rounded-lg mb-4 text-sm">
                    @foreach ($errors->all() as $error)
                        <p>• {{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <form id="registro-form" method="POST" action="{{ route('registro.store') }}" class="space-y-8">
                @csrf

                <!-- Dos columnas -->
                <div class="grid md:grid-cols-2 gap-8">

                    <!-- Columna izquierda -->
                    <div class="space-y-6">

                        <!-- DNI -->
                        <div>
                            <label for="dni" class="flex items-center gap-2 text-sm font-semibold text-white mb-2">
                                <i class="fas fa-id-card text-lg"></i>
                                <span>DNI (8 dígitos)</span>
                            </label>
                            <input 
                                type="text" 
                                id="dni" 
                                name="dni" 
                                maxlength="8" 
                                pattern="[0-9]{8}"
                                required
                                value="{{ old('dni') }}"
                                class="w-full px-4 py-3 rounded-lg bg-white/70 focus:bg-white text-gray-800 placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-pink-500/50 transition duration-300"
                                placeholder="12345678"
                            >
                            @error('dni')
                                <p class="text-red-300 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Nombres -->
                        <div>
                            <label for="nombres" class="flex items-center gap-2 text-sm font-semibold text-white mb-2">
                                <i class="fas fa-user text-lg"></i>
                                <span>Nombres</span>
                            </label>
                            <input 
                                type="text" 
                                id="nombres" 
                                name="nombres" 
                                required
                                value="{{ old('nombres') }}"
                                class="w-full px-4 py-3 rounded-lg bg-white/70 focus:bg-white text-gray-800 placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-pink-500/50 transition duration-300"
                                placeholder="Ej: María"
                            >
                            @error('nombres')
                                <p class="text-red-300 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Apellidos -->
                        <div>
                            <label for="apellidos" class="flex items-center gap-2 text-sm font-semibold text-white mb-2">
                                <i class="fas fa-user-tag text-lg"></i>
                                <span>Apellidos</span>
                            </label>
                            <input 
                                type="text" 
                                id="apellidos" 
                                name="apellidos" 
                                required
                                value="{{ old('apellidos') }}"
                                class="w-full px-4 py-3 rounded-lg bg-white/70 focus:bg-white text-gray-800 placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-pink-500/50 transition duration-300"
                                placeholder="Ej: García López"
                            >
                            @error('apellidos')
                                <p class="text-red-300 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Sexo -->
                        <div>
                            <label for="sexo" class="flex items-center gap-2 text-sm font-semibold text-white mb-2">
                                <i class="fas fa-venus text-lg"></i>
                                <span>Sexo</span>
                            </label>
                            <select 
                                id="sexo" 
                                name="sexo" 
                                required
                                class="w-full px-4 py-3 rounded-lg bg-white/70 focus:bg-white text-gray-800 focus:outline-none focus:ring-2 focus:ring-pink-500/50 transition duration-300"
                            >
                                <option value="">Selecciona tu sexo</option>
                                <option value="Femenino" {{ old('sexo') == 'Femenino' ? 'selected' : '' }}>Femenino</option>
                                <option value="Masculino" {{ old('sexo') == 'Masculino' ? 'selected' : '' }}>Masculino</option>
                                <option value="Otro" {{ old('sexo') == 'Otro' ? 'selected' : '' }}>Otro</option>
                            </select>
                            @error('sexo')
                                <p class="text-red-300 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <!-- Columna derecha -->
                    <div class="space-y-6">

                        <!-- Correo -->
                        <div>
                            <label for="correo" class="flex items-center gap-2 text-sm font-semibold text-white mb-2">
                                <i class="fas fa-envelope text-lg"></i>
                                <span>Correo Electrónico</span>
                            </label>
                            <input 
                                type="email" 
                                id="correo" 
                                name="correo" 
                                required
                                value="{{ old('correo') }}"
                                class="w-full px-4 py-3 rounded-lg bg-white/70 focus:bg-white text-gray-800 placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-pink-500/50 transition duration-300"
                                placeholder="tu@email.com"
                            >
                            @error('correo')
                                <p class="text-red-300 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Teléfono -->
                        <div>
                            <label for="telefono" class="flex items-center gap-2 text-sm font-semibold text-white mb-2">
                                <i class="fas fa-phone text-lg"></i>
                                <span>Teléfono (9 dígitos)</span>
                            </label>
                            <input 
                                type="tel" 
                                id="telefono" 
                                name="telefono" 
                                maxlength="9" 
                                pattern="[0-9]{9}"
                                required
                                value="{{ old('telefono') }}"
                                class="w-full px-4 py-3 rounded-lg bg-white/70 focus:bg-white text-gray-800 placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-pink-500/50 transition duration-300"
                                placeholder="987654321"
                            >
                            @error('telefono')
                                <p class="text-red-300 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- PIN -->
                        <div>
                            <label for="pin" class="flex items-center gap-2 text-sm font-semibold text-white mb-2">
                                <i class="fas fa-lock text-lg"></i>
                                <span>PIN (6 dígitos)</span>
                            </label>
                            <input 
                                type="password" 
                                id="pin" 
                                name="pin" 
                                maxlength="6" 
                                pattern="[0-9]{6}"
                                required
                                inputmode="numeric"
                                class="w-full px-4 py-3 rounded-lg bg-white/70 focus:bg-white text-gray-800 placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-pink-500/50 transition duration-300"
                                placeholder="••••••"
                            >
                            @error('pin')
                                <p class="text-red-300 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Confirmar PIN -->
                        <div>
                            <label for="pin_confirmation" class="flex items-center gap-2 text-sm font-semibold text-white mb-2">
                                <i class="fas fa-lock text-lg"></i>
                                <span>Confirmar PIN</span>
                            </label>
                            <input 
                                type="password" 
                                id="pin_confirmation" 
                                name="pin_confirmation" 
                                maxlength="6" 
                                pattern="[0-9]{6}"
                                required
                                inputmode="numeric"
                                class="w-full px-4 py-3 rounded-lg bg-white/70 focus:bg-white text-gray-800 placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-pink-500/50 transition duration-300"
                                placeholder="••••••"
                            >
                            @error('pin_confirmation')
                                <p class="text-red-300 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Términos -->
                <div class="flex items-start gap-3 pt-4">
                    <input 
                        type="checkbox" 
                        id="terminos" 
                        name="terminos"
                        required
                        class="mt-1"
                    >
                    <label for="terminos" class="text-white/90 text-sm">
                        Acepto los <a href="#" class="text-pink-300 hover:text-pink-200 underline">términos y condiciones</a> 
                        y la <a href="#" class="text-pink-300 hover:text-pink-200 underline">política de privacidad</a>
                    </label>
                </div>

                <!-- Botones -->
                <div class="flex flex-col sm:flex-row gap-4 pt-4">
                    <button 
                        type="submit"
                        id="submitBtn"
                        class="flex-1 bg-purple-600 hover:bg-purple-700 text-white font-bold py-3 px-6 rounded-lg transition duration-300 shadow-lg disabled:opacity-50 disabled:cursor-not-allowed"
                    >
                        <span id="btnText">Crear Cuenta</span>
                        <span id="spinner" class="hidden ml-2 inline-block animate-spin">⟳</span>
                    </button>
                    <a 
                        href="{{ route('login') }}"
                        class="flex-1 bg-white/20 hover:bg-white/30 text-white font-bold py-3 px-6 rounded-lg transition duration-300 text-center"
                    >
                        Ya tengo cuenta
                    </a>
                </div>
            </form>
        </div>
    </div>
</main>

<script>
    document.getElementById('registro-form').addEventListener('submit', function(e) {
        // Prevenir envío duplicado
        const submitBtn = document.getElementById('submitBtn');
        if (submitBtn.disabled) {
            e.preventDefault();
            return;
        }
        
        submitBtn.disabled = true;
        document.getElementById('btnText').textContent = 'Registrando...';
        document.getElementById('spinner').classList.remove('hidden');
    });

    // Si hay errores, permitir reintento
    @if ($errors->any())
        document.getElementById('submitBtn').disabled = false;
        document.getElementById('btnText').textContent = 'Crear Cuenta';
        document.getElementById('spinner').classList.add('hidden');
    @endif
</script>

<style>
    input[type="password"] {
        letter-spacing: 0.3em;
    }

    @media (max-width: 768px) {
        .grid {
            grid-template-columns: 1fr;
        }
    }
</style>
@endsection
