@extends('layouts.auth')

@section('title', 'Iniciar Sesión | WARMI 360')

@section('content')
<main class="min-h-screen flex items-center justify-center relative overflow-hidden py-12 px-4">
    <!-- Video de fondo -->
    <video autoplay muted loop playsinline class="absolute top-0 left-0 w-full h-full object-cover -z-10">
        <source src="{{ asset('img/VideoMujer.mp4') }}" type="video/mp4">
        Tu navegador no soporta videos en HTML5.
    </video>

    <!-- Overlay oscuro -->
    <div class="absolute top-0 left-0 w-full h-full bg-black/30 -z-10"></div>

    <div class="w-full max-w-md px-4">
        <div class="bg-white/12 backdrop-blur-lg rounded-3xl shadow-2xl p-8 border border-white/20">
            <!-- Encabezado -->
            <div class="text-center mb-8">
                <div class="flex items-center justify-center gap-3 mb-4">
                    <img src="{{ asset('img/corazonblanco.png') }}" alt="Logo WARMI 360" class="w-14 h-14">
                    <h1 class="text-2xl font-serif font-bold text-white">Bienvenida</h1>
                </div>
                <p class="text-white/90">Tu espacio seguro, siempre contigo 💜</p>
            </div>

            <!-- Mensajes de error/éxito -->
            @if ($errors->any())
                <div class="bg-red-500/20 border border-red-500 text-red-200 px-4 py-3 rounded-lg mb-4 text-sm">
                    {{ $errors->first() }}
                </div>
            @endif

            @if (session('success'))
                <div class="bg-green-500/20 border border-green-500 text-green-200 px-4 py-3 rounded-lg mb-4 text-sm">
                    {{ session('success') }}
                </div>
            @endif

            <!-- Formulario de Login -->
            <form id="login-form" method="POST" action="{{ route('login.handle') }}" class="space-y-6">
                @csrf

                <!-- Correo Electrónico -->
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
                        class="w-full px-4 py-3 rounded-lg bg-white/70 focus:bg-white text-gray-800 placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-purple-500/50 transition duration-300"
                        placeholder="tu@email.com"
                    >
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
                        pattern="[0-9]{6}"
                        maxlength="6"
                        required
                        inputmode="numeric"
                        class="w-full px-4 py-3 rounded-lg bg-white/70 focus:bg-white text-gray-800 placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-purple-500/50 transition duration-300"
                        placeholder="••••••"
                    >
                </div>

                <!-- Botón Submit -->
                <button 
                    type="submit"
                    id="loginBtn"
                    class="w-full bg-purple-600 hover:bg-purple-700 text-white font-bold py-3 px-4 rounded-lg transition duration-300 shadow-lg mt-8 disabled:opacity-50 disabled:cursor-not-allowed"
                >
                    <span id="btnText">Ingresar</span>
                    <span id="spinner" class="hidden ml-2 inline-block animate-spin">⟳</span>
                </button>
            </form>

            <!-- Enlace a registro -->
            <div class="mt-6 text-center border-t border-white/20 pt-6">
                <p class="text-white/90 text-sm">
                    ¿Aún no tienes cuenta?
                </p>
                <a 
                    href="{{ route('register') }}" 
                    class="inline-block mt-3 bg-white/20 hover:bg-white/30 text-white font-semibold py-2 px-6 rounded-full transition duration-300"
                >
                    Regístrate aquí
                </a>
            </div>
        </div>
    </div>
</main>

<style>
    input[type="password"] {
        letter-spacing: 0.3em;
    }
</style>

<script>
    document.getElementById('login-form').addEventListener('submit', async function(e) {
        e.preventDefault();
        
        const loginBtn = document.getElementById('loginBtn');
        if (loginBtn.disabled) return;
        
        loginBtn.disabled = true;
        document.getElementById('btnText').textContent = 'Ingresando...';
        document.getElementById('spinner').classList.remove('hidden');
        
        const correo = document.getElementById('correo').value;
        const pin = document.getElementById('pin').value;
        
        try {
            const response = await fetch('{{ route('login.handle') }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value
                },
                body: JSON.stringify({ correo, pin })
            });
            
            const contentType = response.headers.get('content-type');
            let data;
            
            if (contentType && contentType.includes('application/json')) {
                data = await response.json();
            } else {
                // Si no es JSON, es un error del servidor
                const text = await response.text();
                console.error('Error del servidor (no JSON):', text);
                loginBtn.disabled = false;
                document.getElementById('btnText').textContent = 'Ingresar';
                document.getElementById('spinner').classList.add('hidden');
                alert('Error del servidor. Por favor contacta con soporte.');
                return;
            }
            
            if (response.ok) {
                // Login exitoso
                if (data.redirect) {
                    window.location.href = data.redirect;
                } else {
                    window.location.href = '/';
                }
            } else {
                // Mostrar errores sin recargar
                loginBtn.disabled = false;
                document.getElementById('btnText').textContent = 'Ingresar';
                document.getElementById('spinner').classList.add('hidden');
                
                alert(data.error || 'Error al ingresar. Por favor intenta de nuevo.');
            }
        } catch (error) {
            console.error('Error:', error);
            loginBtn.disabled = false;
            document.getElementById('btnText').textContent = 'Ingresar';
            document.getElementById('spinner').classList.add('hidden');
            alert('Error de conexión. Por favor intenta de nuevo.');
        }
    });
</script>
