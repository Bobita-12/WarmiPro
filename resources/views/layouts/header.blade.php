<header id="header" class="bg-white/80 backdrop-blur-lg fixed top-0 left-0 right-0 z-50 shadow-sm">
    <nav class="container mx-auto px-6 py-4 flex justify-between items-center">
        <a href="{{ route('home') }}" class="text-2xl font-bold text-text-dark font-serif">
            <img src="{{ asset('img/warmi360.png') }}" alt="Logo WARMI 360" class="rounded-2xl w-full max-w-[7rem]">
        </a>
        
        <div class="hidden lg:flex items-center space-x-8">
            <a href="{{ route('home') }}" class="text-text-dark hover:text-primary transition duration-300">Inicio</a>
            <a href="{{ route('tienda') }}" class="text-text-dark hover:text-primary transition duration-300">Tienda</a>
            <a href="{{ route('biblioteca') }}" class="text-text-dark hover:text-primary transition duration-300">Biblioteca</a>
            <a href="{{ route('eventos') }}" class="text-text-dark hover:text-primary transition duration-300">Eventos</a>
            <a href="{{ route('descargas') }}" class="text-text-dark hover:text-primary transition duration-300">Descargar</a> 
        </div>
        
        <div class="hidden lg:flex items-center space-x-4">
            <a href="{{ route('login') }}" class="text-text-dark font-semibold hover:text-primary transition duration-300">Iniciar Sesión</a>
            <a href="{{ route('register') }}" class="bg-primary text-white py-2 px-6 rounded-full font-semibold hover:bg-primary-light transition duration-300 hover:shadow-lg">Regístrate</a>
        </div>
        
        <!-- Mobile Menu Button -->
        <button id="mobile-menu-button" class="lg:hidden text-text-dark focus:outline-none">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7"></path>
            </svg>
        </button>
    </nav>
    
    <!-- Mobile Menu -->
    <div id="mobile-menu" class="hidden lg:hidden px-6 pb-4 space-y-2 bg-white/95 backdrop-blur-md">
        <a href="{{ route('home') }}" class="block text-text-dark hover:text-primary transition duration-300 py-2">Inicio</a>
        <a href="{{ route('tienda') }}" class="block text-text-dark hover:text-primary transition duration-300 py-2">Tienda</a>
        <a href="{{ route('biblioteca') }}" class="block text-text-dark hover:text-primary transition duration-300 py-2">Biblioteca</a>
        <a href="{{ route('eventos') }}" class="block text-text-dark hover:text-primary transition duration-300 py-2">Eventos</a>
        <a href="{{ route('descargas') }}" class="block text-text-dark hover:text-primary transition duration-300 py-2">Descargar</a> 

        <div class="border-t border-gray-200 my-4"></div>
        <a href="{{ route('login') }}" class="block text-text-dark font-semibold py-2">Iniciar Sesión</a>
        <a href="{{ route('register') }}" class="block w-full text-center bg-primary text-white py-2 px-6 rounded-full font-semibold mt-2 hover:bg-primary-light transition duration-300 hover:shadow-lg">Regístrate</a>
    </div>
</header>
