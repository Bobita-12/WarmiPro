@extends('layouts.app')

@section('content')
<!-- Hero Section -->
<section class="py-32 pt-40 bg-background-light">
    <div class="max-w-7xl mx-auto px-4 grid md:grid-cols-2 gap-12 items-center">
        <!-- Left Side: Text -->
        <div class="text-center md:text-left">
            <h1 class="text-4xl md:text-6xl font-serif font-bold text-text-dark leading-tight mb-4 animate-fade-in">
                Tu seguridad, tu voz, tu comunidad.
            </h1>
            <p class="text-lg md:text-xl text-text-muted mb-8 animate-fade-in" style="animation-delay: 0.2s;">
                WARMI 360 es una app creada por y para mujeres peruanas. Conecta, protege y empodera.
            </p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center md:justify-start animate-fade-in" style="animation-delay: 0.4s;">
                <a href="https://play.google.com/store/apps/details?id=com.omnious.systems.siscmujernr.gdx" class="bg-primary text-white py-3 px-6 rounded-full font-semibold hover:bg-primary-light transition duration-300 shadow-lg flex items-center justify-center gap-2">
                    <i class="fab fa-google-play"></i> Descargar App
                </a>
                <a href="{{ route('tienda') }}" class="bg-white text-primary py-3 px-6 rounded-full font-semibold hover:bg-gray-50 transition duration-300 shadow-lg border border-secondary flex items-center justify-center gap-2">
                    <i class="fas fa-gem"></i> Comprar Dije
                </a>
            </div>
        </div>

        <!-- Right Side: Phone Mockup -->
        <div class="flex justify-center items-center animate-fade-in" style="animation-delay: 0.3s;">
            <div class="relative">
                <!-- Phone Mockup -->
                <div class="device-mockup h-[550px] w-[270px] border-[14px] border-text-dark rounded-[40px] shadow-2xl overflow-hidden">
                    <div class="w-full h-full rounded-[30px] overflow-hidden bg-white">
                        <img 
                            src="https://scontent.fpio4-1.fna.fbcdn.net/v/t39.30808-6/566379556_122115771038995175_2164056722131722226_n.jpg?_nc_cat=100&ccb=1-7&_nc_sid=127cfc&_nc_ohc=hMXWcJYm3TUQ7kNvwHyHSqN&_nc_oc=AdmdXhD3wj4F9vpe2brawxFg-P2I1Hwuk8u0DbPdLraTbHwcyDZGBArGhI0x3KxDLNkhp8qA1VfekDaRz9re6BSO&_nc_zt=23&_nc_ht=scontent.fpio4-1.fna&_nc_gid=ilz9DgWTAnjhN03m4CwHbg&oh=00_Afexzwbf6T1bf1MVDDvRyUwg-zDjS-BWGqtsHm8j5N9_1A&oe=69008B01" 
                            alt="WARMI 360 App" 
                            class="w-full h-full object-cover"
                        >
                    </div>
                    <!-- Notch -->
                    <div class="absolute top-0 left-1/2 transform -translate-x-1/2 w-32 h-5 bg-text-dark rounded-b-3xl z-10"></div>
                    <!-- Side Button -->
                    <div class="absolute top-32 -right-[17px] w-1 h-16 bg-text-dark rounded-r-md"></div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- How it Works Section -->
<section class="py-24 bg-white">
    <div class="max-w-7xl mx-auto px-4">
        <div class="text-center mb-16">
            <h2 class="text-4xl md:text-5xl font-serif font-bold text-text-dark mb-4 animate-fade-in">
                ¿Cómo Funciona el Ecosistema?
            </h2>
            <p class="text-lg text-text-muted max-w-3xl mx-auto animate-fade-in" style="animation-delay: 0.2s;">
                Cuatro pilares interconectados para tu seguridad y bienestar integral.
            </p>
        </div>

        <div class="grid md:grid-cols-5 items-center gap-8">
            <!-- Left Pilares (1 & 3) -->
            <div class="md:col-span-2 space-y-12">
                @foreach($pilares as $pilar)
                    @if($pilar['numero'] == '1' || $pilar['numero'] == '3')
                    <div class="text-center md:text-right animate-fade-in" style="animation-delay: {{ 0.3 + ($pilar['numero'] * 0.2) }}s;">
                        <i class="fas {{ $pilar['icono'] }} fa-2x text-primary mb-3"></i>
                        <h3 class="font-bold text-xl mb-2 text-text-dark">{{ $pilar['numero'] }}. {{ $pilar['titulo'] }}</h3>
                        <p class="text-text-muted text-sm">{{ $pilar['descripcion'] }}</p>
                    </div>
                    @endif
                @endforeach
            </div>

            <!-- Center Image -->
            <div class="md:col-span-1 flex justify-center animate-fade-in" style="animation-delay: 0.5s;">
                <div class="device-mockup h-[450px] w-[220px] border-[14px] border-text-dark rounded-[40px] shadow-2xl overflow-hidden">
                    <div class="w-full h-full rounded-[30px] overflow-hidden bg-white">
                        <img 
                            src="https://scontent.fpio4-1.fna.fbcdn.net/v/t39.30808-6/570013173_122115770756995175_4873684775107350875_n.jpg?_nc_cat=109&ccb=1-7&_nc_sid=127cfc&_nc_ohc=kEm4mSYk77IQ7kNvwHlccXs&_nc_oc=AdlR3hmQWnXUaH-h2vq5tK2nhQOSLOqikkY5Qv8HLj78AFKIC7Wr6zaDVkFdE-Z5G3kad5_g5KCxA9Xvna8ouVCe&_nc_zt=23&_nc_ht=scontent.fpio4-1.fna&_nc_gid=sRzlD0Y_RIRIxrMGqLeK-Q&oh=00_AffFnB5h4ZK6YOFRERljFdzdckcItxUu9We0Gw1ejWEBDw&oe=69008523" 
                            alt="Ecosistema WARMI" 
                            class="w-full h-full object-cover"
                        >
                    </div>
                    <!-- Notch -->
                    <div class="absolute top-0 left-1/2 transform -translate-x-1/2 w-28 h-4 bg-text-dark rounded-b-3xl z-10"></div>
                </div>
            </div>

            <!-- Right Pilares (2 & 4) -->
            <div class="md:col-span-2 space-y-12">
                @foreach($pilares as $pilar)
                    @if($pilar['numero'] == '2' || $pilar['numero'] == '4')
                    <div class="text-center md:text-left animate-fade-in" style="animation-delay: {{ 0.4 + ($pilar['numero'] * 0.2) }}s;">
                        <i class="fas {{ $pilar['icono'] }} fa-2x text-primary mb-3"></i>
                        <h3 class="font-bold text-xl mb-2 text-text-dark">{{ $pilar['numero'] }}. {{ $pilar['titulo'] }}</h3>
                        <p class="text-text-muted text-sm">{{ $pilar['descripcion'] }}</p>
                    </div>
                    @endif
                @endforeach
            </div>
        </div>
    </div>
</section>

<!-- Dije/App Toggle Section -->
<section class="py-24 bg-background-light">
    <div class="max-w-7xl mx-auto px-4">
        <div class="text-center mb-16">
            <h2 class="text-4xl md:text-5xl font-serif font-bold text-text-dark mb-4 animate-fade-in">
                Tu Conexión Directa a la Seguridad
            </h2>
            <p class="text-lg text-text-muted max-w-3xl mx-auto animate-fade-in" style="animation-delay: 0.2s;">
                Descubre cómo el dije y la app trabajan juntos para protegerte.
            </p>
            
            <!-- Toggle Buttons -->
            <div class="mt-8 flex justify-center animate-fade-in" style="animation-delay: 0.4s;">
                <div class="flex p-1.5 bg-white rounded-full shadow-md">
                    <button 
                        id="dije-btn" 
                        class="px-6 py-3 rounded-full font-semibold transition-all duration-300 active-toggle"
                        onclick="switchTab('dije')"
                    >
                        El Dije Inteligente
                    </button>
                    <button 
                        id="app-btn" 
                        class="px-6 py-3 rounded-full font-semibold transition-all duration-300 inactive-toggle"
                        onclick="switchTab('app')"
                    >
                        La App Móvil
                    </button>
                </div>
            </div>
        </div>

        <!-- Dije Content -->
        <div id="dije-content" class="grid md:grid-cols-2 gap-12 items-center animate-fade-in visible-tab">
            <div class="animate-fade-in" style="animation-delay: 0.3s;">
                <img 
                    src="https://scontent.fpio4-1.fna.fbcdn.net/v/t39.30808-6/571689730_122115771962995175_5694448628838825968_n.jpg?_nc_cat=105&ccb=1-7&_nc_sid=127cfc&_nc_ohc=IX2YXYRbHo4Q7kNvwHfNB6Q&_nc_oc=AdmzcsQXrjrWCVkSMdQkaq9Cy1dBu--uuXFsWYAkZUDe0lWuHv1jDu--7nrktoflf7pya_USZFvyvvRmo54XaQEF&_nc_zt=23&_nc_ht=scontent.fpio4-1.fna&_nc_gid=tiOzYM1RrHgRtVgkimJ9Dg&oh=00_AfdrZKibbsNMhmzk8dNmWkjKFkfqJMHauqJIHT3QSIdHaQ&oe=69007432" 
                    alt="Dije Inteligente" 
                    class="rounded-2xl shadow-xl w-full"
                >
            </div>
            <div class="space-y-6">
                <h3 class="text-3xl font-bold font-serif text-text-dark">Discreto, Elegante y Poderoso</h3>
                
                <div class="flex items-start gap-4">
                    <i class="fas fa-satellite-dish text-primary text-2xl mt-1 flex-shrink-0"></i>
                    <div>
                        <h4 class="font-bold text-lg text-text-dark">Activación Rápida</h4>
                        <p class="text-text-muted">Presiona el botón para enviar una alerta silenciosa e inmediata a tu red de confianza.</p>
                    </div>
                </div>

                <div class="flex items-start gap-4">
                    <i class="fas fa-location-arrow text-primary text-2xl mt-1 flex-shrink-0"></i>
                    <div>
                        <h4 class="font-bold text-lg text-text-dark">GPS Preciso</h4>
                        <p class="text-text-muted">Tu ubicación exacta se comparte con tu red y, si lo deseas, con las autoridades.</p>
                    </div>
                </div>

                <div class="flex items-start gap-4">
                    <i class="fas fa-battery-full text-primary text-2xl mt-1 flex-shrink-0"></i>
                    <div>
                        <h4 class="font-bold text-lg text-text-dark">Batería de Larga Duración</h4>
                        <p class="text-text-muted">Diseñado para acompañarte siempre, sin preocuparte por cargarlo constantemente.</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- App Content -->
        <div id="app-content" class="grid md:grid-cols-2 gap-12 items-center hidden animate-fade-in">
            <div class="animate-fade-in" style="animation-delay: 0.3s;">
                <img 
                    src="https://scontent.fpio4-1.fna.fbcdn.net/v/t39.30808-6/569682652_122115772478995175_1466212174315262089_n.jpg?stp=dst-jpg_s1080x2048_tt6&_nc_cat=110&ccb=1-7&_nc_sid=127cfc&_nc_ohc=hAIg-P0VCUgQ7kNvwEYskKB&_nc_oc=AdmpftGN75Zf9HFyvAjJ_0qymn6ouxrqZKu78GW0FXXxcVXzgnWsXSZvYJUS1t9iMNxS33Lc_G9TYCMTwhBGZYcn&_nc_zt=23&_nc_ht=scontent.fpio4-1.fna&_nc_gid=FEaptUt_6GuHWvWWyvtFcw&oh=00_Afe8pORG9Ix_yEGBF1lNZp91Hv59eyzYyVAtORD85PafkA&oe=69008957" 
                    alt="App Móvil" 
                    class="rounded-2xl shadow-xl w-full"
                >
            </div>
            <div class="space-y-6">
                <h3 class="text-3xl font-bold font-serif text-text-dark">Tu Centro de Bienestar Digital</h3>
                
                <div class="flex items-start gap-4">
                    <i class="fas fa-user-friends text-primary text-2xl mt-1 flex-shrink-0"></i>
                    <div>
                        <h4 class="font-bold text-lg text-text-dark">Red de Sororidad</h4>
                        <p class="text-text-muted">Conecta con tu red de confianza, únete a grupos de apoyo y chatea en un entorno seguro.</p>
                    </div>
                </div>

                <div class="flex items-start gap-4">
                    <i class="fas fa-heartbeat text-primary text-2xl mt-1 flex-shrink-0"></i>
                    <div>
                        <h4 class="font-bold text-lg text-text-dark">Rituales de Autocuidado</h4>
                        <p class="text-text-muted">Accede a meditaciones, ejercicios de respiración y contenido de bienestar emocional.</p>
                    </div>
                </div>

                <div class="flex items-start gap-4">
                    <i class="fas fa-shield-alt text-primary text-2xl mt-1 flex-shrink-0"></i>
                    <div>
                        <h4 class="font-bold text-lg text-text-dark">Recursos de Ayuda</h4>
                        <p class="text-text-muted">Encuentra directorios de centros de ayuda legal y psicológica, y artículos sobre tus derechos.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Final CTA Section -->
<section class="py-24 bg-white">
    <div class="max-w-7xl mx-auto px-4">
        <div class="bg-white rounded-2xl shadow-xl overflow-hidden grid md:grid-cols-2 items-center">
            <!-- Left Content -->
            <div class="p-12 animate-fade-in">
                <h2 class="text-3xl md:text-4xl font-serif font-bold text-text-dark mb-4">
                    Descarga la App WARMI 360
                </h2>
                <p class="text-text-muted mb-8 text-lg">
                    Accede a un ecosistema completo de herramientas de bienestar, seguridad y sororidad. Disponible en las principales tiendas de aplicaciones.
                </p>
                <div class="flex flex-col sm:flex-row gap-4">
                    <a href="https://play.google.com/store/apps/details?id=com.omnious.systems.siscmujernr.gdx" class="bg-primary text-white py-3 px-6 rounded-full font-semibold hover:bg-primary-light transition duration-300 shadow-lg flex items-center justify-center gap-2">
                        <i class="fab fa-google-play"></i> Google Play
                    </a>
                    <a href="#" class="bg-text-dark text-white py-3 px-6 rounded-full font-semibold hover:bg-black transition duration-300 shadow-lg flex items-center justify-center gap-2">
                        <i class="fab fa-apple"></i> App Store
                    </a>
                </div>
            </div>

            <!-- Right Mockups -->
            <div class="hidden md:block relative h-full min-h-[400px] p-12 animate-fade-in" style="animation-delay: 0.2s;">
                <div class="absolute -bottom-16 -right-16 w-80 h-80 bg-primary-light rounded-full opacity-50"></div>
                <div class="absolute -top-16 -right-5 w-96 h-96 bg-secondary rounded-full opacity-50"></div>
                
                <!-- Phone 1 -->
                <div class="absolute bottom-0 right-10 transform -translate-y-12 -rotate-12 z-10">
                    <div class="device-mockup h-[350px] w-[170px] border-[12px] border-text-dark rounded-[35px] shadow-2xl overflow-hidden">
                        <div class="w-full h-full rounded-[25px] overflow-hidden bg-white">
                            <img 
                                src="https://scontent.fpio4-1.fna.fbcdn.net/v/t39.30808-6/568860854_122115772724995175_4599378301257160436_n.jpg?_nc_cat=100&ccb=1-7&_nc_sid=127cfc&_nc_ohc=EmpxCTS64DwQ7kNvwF-inF0&_nc_oc=Adm3C2F3l_xlfbLJxItvSA4H3_tUFsh9GXr8DjLYxl9fBSwJZp69fmrAxxw3fzRD15gOVTYBzhAklDY5s9ZbL6gi&_nc_zt=23&_nc_ht=scontent.fpio4-1.fna&_nc_gid=wcDcWSRZYzLw0C30KfJTIQ&oh=00_AfduZInnp7QuIhvGXzTEkwg1X1xwhjIYyzoHsiX22oQ_Jw&oe=69008B40" 
                                alt="App Screenshot 1" 
                                class="w-full h-full object-cover"
                            >
                        </div>
                        <div class="absolute top-0 left-1/2 transform -translate-x-1/2 w-24 h-3 bg-text-dark rounded-b-2xl z-10"></div>
                    </div>
                </div>

                <!-- Phone 2 -->
                <div class="absolute bottom-0 right-32 z-0">
                    <div class="device-mockup h-[350px] w-[170px] border-[12px] border-text-dark rounded-[35px] shadow-2xl overflow-hidden">
                        <div class="w-full h-full rounded-[25px] overflow-hidden bg-white">
                            <img 
                                src="https://scontent.fpio4-1.fna.fbcdn.net/v/t39.30808-6/569527461_122115772802995175_8444061899368000570_n.jpg?_nc_cat=105&ccb=1-7&_nc_sid=127cfc&_nc_ohc=cyh9Ye_3bRsQ7kNvwH0h6HN&_nc_oc=AdkySlF9a-fk07bquq3jlSCWu5mFHa7X6hfpj6-Gb6BFJeuNVMvA9WNIe_3v4kdHj12yYLKaDYlAWW59S2bpBlVp&_nc_zt=23&_nc_ht=scontent.fpio4-1.fna&_nc_gid=VqKe6EQmDm9VEpb-Vq_k7Q&oh=00_AffHTWWo-g6eKu1RF7b75hxtBki_BdNXO4PkwuyM5XL0vA&oe=6900A432" 
                                alt="App Screenshot 2" 
                                class="w-full h-full object-cover"
                            >
                        </div>
                        <div class="absolute top-0 left-1/2 transform -translate-x-1/2 w-24 h-3 bg-text-dark rounded-b-2xl z-10"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
    @keyframes fade-in {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .animate-fade-in {
        animation: fade-in 0.6s ease-out forwards;
        opacity: 0;
    }

    .device-mockup {
        position: relative;
    }

    .active-toggle {
        @apply bg-primary text-white shadow-md;
    }

    .inactive-toggle {
        @apply bg-white text-text-dark border border-background-light;
    }

    .visible-tab {
        display: grid;
    }
</style>

<script>
    function switchTab(tab) {
        const dijeContent = document.getElementById('dije-content');
        const appContent = document.getElementById('app-content');
        const dijeBtn = document.getElementById('dije-btn');
        const appBtn = document.getElementById('app-btn');

        if (tab === 'dije') {
            dijeContent.classList.remove('hidden');
            appContent.classList.add('hidden');
            dijeBtn.classList.add('active-toggle');
            dijeBtn.classList.remove('inactive-toggle');
            appBtn.classList.add('inactive-toggle');
            appBtn.classList.remove('active-toggle');
        } else {
            appContent.classList.remove('hidden');
            dijeContent.classList.add('hidden');
            appBtn.classList.add('active-toggle');
            appBtn.classList.remove('inactive-toggle');
            dijeBtn.classList.add('inactive-toggle');
            dijeBtn.classList.remove('active-toggle');
        }
    }
</script>
@endsection
