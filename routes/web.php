<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\EventosController;
use App\Http\Controllers\BibliotecaController;
use App\Http\Controllers\DescargasController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ProductoController;

// Rutas principales
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/tienda', [HomeController::class, 'tienda'])->name('tienda');
Route::get('/biblioteca', [BibliotecaController::class, 'index'])->name('biblioteca');
Route::get('/eventos', [EventosController::class, 'index'])->name('eventos');
Route::get('/descargas', [DescargasController::class, 'index'])->name('descargas');

// Rutas de autenticación
Route::get('/login', [AuthController::class, 'login'])->name('login');
Route::get('/register', [AuthController::class, 'register'])->name('register');
Route::post('/registro-store', [AuthController::class, 'store'])->name('registro.store');
Route::post('/login-handle', [AuthController::class, 'handleLogin'])->name('login.handle');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Rutas de administración
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/usuarios', [AdminController::class, 'usuarios'])->name('usuarios');
    Route::post('/usuarios', [AdminController::class, 'crearUsuario'])->name('usuarios.store');
    Route::put('/usuarios/{id}', [AdminController::class, 'actualizarUsuario'])->name('usuarios.update');
    Route::delete('/usuarios/{id}', [AdminController::class, 'eliminarUsuario'])->name('usuarios.delete');
    
    // Rutas de productos
    Route::get('/productos', [ProductoController::class, 'index'])->name('productos');
    Route::post('/productos', [ProductoController::class, 'store'])->name('productos.store');
    
    // Rutas de categorías (ANTES de productos/{id})
    Route::post('/categorias', [ProductoController::class, 'storeCategoria'])->name('categorias.store');
    Route::delete('/categorias/{id}', [ProductoController::class, 'destroyCategoria'])->name('categorias.destroy');
    
    // Rutas de productos específicas
    Route::get('/productos/{id}', [ProductoController::class, 'show'])->name('productos.show');
    Route::put('/productos/{id}', [ProductoController::class, 'update'])->name('productos.update');
    Route::delete('/productos/{id}', [ProductoController::class, 'destroy'])->name('productos.destroy');
    
    // Rutas de eventos
    Route::get('/eventos', [EventosController::class, 'adminIndex'])->name('eventos');
    Route::post('/eventos', [EventosController::class, 'store'])->middleware('web')->name('eventos.store');
    Route::put('/eventos/{id}', [EventosController::class, 'update'])->middleware('web')->name('eventos.update');
    Route::delete('/eventos/{id}', [EventosController::class, 'destroy'])->middleware('web')->name('eventos.destroy');
    
    // Rutas de configuración
    Route::get('/configuracion', [AdminController::class, 'configuracion'])->name('configuracion');
    
    // Rutas de planes
    Route::get('/planes', [AdminController::class, 'planes'])->name('planes');
    Route::post('/planes', [AdminController::class, 'crearPlan'])->name('planes.crear');
    Route::put('/planes/{id}', [AdminController::class, 'actualizarPlan'])->name('planes.actualizar');
    Route::delete('/planes/{id}', [AdminController::class, 'eliminarPlan'])->name('planes.eliminar');
    
    // Rutas de biblioteca
    Route::get('/biblioteca', [AdminController::class, 'biblioteca'])->name('biblioteca');
    Route::post('/biblioteca', [AdminController::class, 'crearRecurso'])->name('biblioteca.crear');
    Route::put('/biblioteca/{id}', [AdminController::class, 'actualizarRecurso'])->name('biblioteca.actualizar');
    Route::delete('/biblioteca/{id}', [AdminController::class, 'eliminarRecurso'])->name('biblioteca.eliminar');
});

// API Routes para formularios AJAX (fuera del prefix admin para evitar problemas de routing)
Route::post('/api/eventos', [EventosController::class, 'store'])->name('api.eventos.store');
Route::put('/api/eventos/{id}', [EventosController::class, 'update'])->name('api.eventos.update');
Route::delete('/api/eventos/{id}', [EventosController::class, 'destroy'])->name('api.eventos.destroy');

// Test route
Route::get('/api/test-json', function () {
    return response()->json([
        'success' => true,
        'message' => 'Test passed',
        'timestamp' => now()
    ], 200)->header('Content-Type', 'application/json');
});

