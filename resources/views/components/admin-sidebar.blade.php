<!-- Admin Sidebar -->
<aside id="adminSidebar" class="fixed left-0 top-20 w-64 h-[calc(100vh-5rem)] bg-white border-r border-secondary shadow-lg overflow-y-auto z-40 hidden lg:block transition-all duration-300">
    <nav class="p-4 space-y-2">
        <a href="{{ route('admin.dashboard') }}" class="tab-btn {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <i class="fas fa-chart-line mr-3"></i>
            <span class="sidebar-label">Dashboard</span>
        </a>
        
        <a href="{{ route('admin.usuarios') }}" class="tab-btn {{ request()->routeIs('admin.usuarios') ? 'active' : '' }}">
            <i class="fas fa-users mr-3"></i>
            <span class="sidebar-label">Usuarias</span>
        </a>
        
        <a href="{{ route('admin.productos') }}" class="tab-btn {{ request()->routeIs('admin.productos') ? 'active' : '' }}">
            <i class="fas fa-shopping-bag mr-3"></i>
            <span class="sidebar-label">Productos</span>
        </a>
        
        <a href="{{ route('admin.planes') }}" class="tab-btn {{ request()->routeIs('admin.planes') ? 'active' : '' }}">
            <i class="fas fa-star mr-3"></i>
            <span class="sidebar-label">Planes</span>
        </a>
        
        <a href="{{ route('admin.biblioteca') }}" class="tab-btn {{ request()->routeIs('admin.biblioteca') ? 'active' : '' }}">
            <i class="fas fa-book mr-3"></i>
            <span class="sidebar-label">Biblioteca</span>
        </a>
        
        <a href="{{ route('admin.eventos') }}" class="tab-btn {{ request()->routeIs('admin.eventos') ? 'active' : '' }}">
            <i class="fas fa-calendar mr-3"></i>
            <span class="sidebar-label">Eventos</span>
        </a>
    </nav>
</aside>

<script>
function toggleSidebarCollapse() {
    const sidebar = document.getElementById('adminSidebar');
    const icon = document.getElementById('sidebarToggleIcon');
    const main = document.querySelector('main');
    
    if (sidebar.classList.contains('w-64')) {
        // Contraer
        sidebar.classList.remove('w-64');
        sidebar.classList.add('w-20');
        document.querySelectorAll('.sidebar-label').forEach(el => {
            el.classList.add('hidden');
        });
        icon.classList.remove('fa-chevron-left');
        icon.classList.add('fa-chevron-right');
        main.classList.remove('lg:ml-64');
        main.classList.add('lg:ml-20');
    } else {
        // Expandir
        sidebar.classList.remove('w-20');
        sidebar.classList.add('w-64');
        document.querySelectorAll('.sidebar-label').forEach(el => {
            el.classList.remove('hidden');
        });
        icon.classList.remove('fa-chevron-right');
        icon.classList.add('fa-chevron-left');
        main.classList.remove('lg:ml-20');
        main.classList.add('lg:ml-64');
    }
}
</script>

