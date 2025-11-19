@extends('layouts.admin')

@section('admin-title', 'Configuración')
@section('admin-subtitle', 'Ajusta la configuración de tu plataforma')

@section('admin-content')
<div class="max-w-2xl">
    <!-- Configuración General -->
    <div class="glassmorphism-card p-6 rounded-2xl shadow-lg mb-6">
        <h3 class="text-lg font-bold text-text-dark mb-4">Configuración General</h3>
        <form class="space-y-4">
            <div>
                <label class="block text-sm font-semibold text-text-muted mb-2">Nombre de la Plataforma</label>
                <input type="text" value="WARMI 360" class="form-input rounded-lg border border-secondary w-full">
            </div>
            <div>
                <label class="block text-sm font-semibold text-text-muted mb-2">Email de Contacto</label>
                <input type="email" value="warmi360peru@gmail.com" class="form-input rounded-lg border border-secondary w-full">
            </div>
            <div>
                <label class="block text-sm font-semibold text-text-muted mb-2">Teléfono</label>
                <input type="tel" value="+51 987 654 321" class="form-input rounded-lg border border-secondary w-full">
            </div>
            <button type="submit" class="w-full bg-primary text-white py-2 px-6 rounded-lg hover:bg-primary-light transition font-semibold">
                <i class="fas fa-save mr-2"></i> Guardar Cambios
            </button>
        </form>
    </div>

    <!-- Configuración de Notificaciones -->
    <div class="glassmorphism-card p-6 rounded-2xl shadow-lg mb-6">
        <h3 class="text-lg font-bold text-text-dark mb-4">Notificaciones</h3>
        <div class="space-y-3">
            <label class="flex items-center gap-3 p-3 rounded-lg hover:bg-background-light cursor-pointer">
                <input type="checkbox" checked class="w-4 h-4">
                <span class="text-text-dark font-semibold">Nuevos registros de usuarias</span>
            </label>
            <label class="flex items-center gap-3 p-3 rounded-lg hover:bg-background-light cursor-pointer">
                <input type="checkbox" checked class="w-4 h-4">
                <span class="text-text-dark font-semibold">Nuevos pedidos</span>
            </label>
            <label class="flex items-center gap-3 p-3 rounded-lg hover:bg-background-light cursor-pointer">
                <input type="checkbox" class="w-4 h-4">
                <span class="text-text-dark font-semibold">Reportes de errores</span>
            </label>
            <label class="flex items-center gap-3 p-3 rounded-lg hover:bg-background-light cursor-pointer">
                <input type="checkbox" checked class="w-4 h-4">
                <span class="text-text-dark font-semibold">Comentarios de usuarias</span>
            </label>
        </div>
    </div>

    <!-- Seguridad -->
    <div class="glassmorphism-card p-6 rounded-2xl shadow-lg mb-6">
        <h3 class="text-lg font-bold text-text-dark mb-4">Seguridad</h3>
        <form class="space-y-4">
            <div>
                <label class="block text-sm font-semibold text-text-muted mb-2">Cambiar Contraseña</label>
                <input type="password" placeholder="Contraseña actual" class="form-input rounded-lg border border-secondary w-full mb-2">
                <input type="password" placeholder="Nueva contraseña" class="form-input rounded-lg border border-secondary w-full mb-2">
                <input type="password" placeholder="Confirmar contraseña" class="form-input rounded-lg border border-secondary w-full">
            </div>
            <button type="submit" class="w-full bg-primary text-white py-2 px-6 rounded-lg hover:bg-primary-light transition font-semibold">
                <i class="fas fa-lock mr-2"></i> Actualizar Contraseña
            </button>
        </form>
    </div>

    <!-- Zona de Peligro -->
    <div class="glassmorphism-card p-6 rounded-2xl shadow-lg border border-red-300 bg-red-50/50">
        <h3 class="text-lg font-bold text-red-600 mb-4">Zona de Peligro</h3>
        <p class="text-text-muted text-sm mb-4">Estas acciones no se pueden deshacer. Procede con cuidado.</p>
        <button class="w-full bg-red-600 text-white py-2 px-6 rounded-lg hover:bg-red-700 transition font-semibold">
            <i class="fas fa-exclamation-triangle mr-2"></i> Limpiar Caché
        </button>
        <button class="w-full bg-red-600 text-white py-2 px-6 rounded-lg hover:bg-red-700 transition font-semibold mt-2">
            <i class="fas fa-database mr-2"></i> Hacer Backup
        </button>
    </div>
</div>
@endsection
