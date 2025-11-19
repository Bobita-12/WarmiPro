<!-- Admin Header -->
<header class="fixed top-0 left-0 right-0 bg-white border-b border-secondary h-20 flex items-center px-6 md:px-8 shadow-sm" style="z-index: 120;">
    <div class="w-full flex justify-between items-center">
        <!-- Left: Toggle Button -->
        <div class="flex items-center gap-3">
            <button onclick="toggleSidebarCollapse()" class="hidden lg:flex bg-primary text-white w-10 h-10 rounded-full flex items-center justify-center hover:bg-primary-light transition shadow-lg" title="Minimizar/Expandir Sidebar">
                <i id="sidebarToggleIcon" class="fas fa-chevron-left text-sm"></i>
            </button>
            <h2 class="text-lg font-serif font-bold text-text-dark">WARMI 360</h2>
        </div>
        
        <!-- Right: User Profile -->
        <div class="relative">
            <button id="profileBtn" class="flex items-center gap-2 text-text-dark font-semibold hover:text-primary transition px-3 py-2 rounded-lg hover:bg-background-light" onclick="toggleDropdown(event)">
                <div class="w-9 h-9 rounded-full border-2 border-primary bg-primary flex items-center justify-center text-white font-bold text-sm">
                    A
                </div>
                <span class="hidden sm:inline text-sm">Admin</span>
                <i class="fas fa-chevron-down text-xs hidden sm:inline"></i>
            </button>
            
            <!-- Dropdown Menu -->
            <div id="profileMenu" class="hidden absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-xl border border-secondary z-50">
                <div class="px-4 py-3 border-b border-secondary bg-background-light rounded-t-lg">
                    <p class="text-xs text-text-muted font-semibold">SESIÓN ACTIVA</p>
                </div>
                <a href="{{ route('admin.configuracion') }}" class="flex items-center gap-2 px-4 py-3 text-text-dark hover:bg-background-light transition text-sm">
                    <i class="fas fa-cog text-primary"></i> Configuración
                </a>
                <div class="border-t border-secondary"></div>
                <form method="POST" action="{{ route('logout') }}" class="w-full">
                    @csrf
                    <button type="submit" class="w-full flex items-center gap-2 px-4 py-3 text-red-600 hover:bg-red-50 transition text-sm font-semibold rounded-b-lg">
                        <i class="fas fa-sign-out-alt"></i> Cerrar Sesión
                    </button>
                </form>
            </div>
        </div>
    </div>
</header>

<script>
function toggleDropdown(e) {
    e.stopPropagation();
    const menu = document.getElementById('profileMenu');
    menu.classList.toggle('hidden');
}

document.addEventListener('click', function() {
    const menu = document.getElementById('profileMenu');
    menu.classList.add('hidden');
});

document.getElementById('profileMenu')?.addEventListener('click', function(e) {
    e.stopPropagation();
});
</script>
