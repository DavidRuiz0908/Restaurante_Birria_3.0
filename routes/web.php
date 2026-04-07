<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\CocinaController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminPlatilloController;
use App\Http\Controllers\AdminInsumoController;

// 1. Redirigir la raíz (localhost:8000) directo al login
Route::get('/', function () {
    return redirect('/login');
});

// === RUTAS PROTEGIDAS ===
Route::middleware('auth')->group(function () {

    // === RUTAS DEL PERFIL (Faltaban estas para que no truene la vista) ===
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    
    // EL CONTROL DE TRÁFICO (Aquí evitamos el bucle)
    Route::get('/dashboard', function () {
        $rol = auth()->user()->rol; // Leemos el rol exacto de la DB

        // Si es cocinero o admin, va a la cocina
        if ($rol === 'cocinero' || $rol === 'admin') {
            return redirect('/cocina');
        }
        
        // Si es mesero, va al menú
        if ($rol === 'mesero') {
            return redirect('/menu'); // Si quieres que vaya a pedidos, pon '/pedidos'
        }

        // Si por error tiene otro rol raro, mostramos error en vez de hacer bucle
        return abort(403, 'Tu usuario no tiene un rol válido asignado.');
    })->name('dashboard');

    // === ZONA DE MESEROS ===
    Route::middleware('role:mesero')->group(function () {
        // Asegúrate de que esta ruta coincida con el return redirect() de arriba
        Route::get('/menu', [MenuController::class, 'index'])->name('menu');
        Route::get('/carrito', [MenuController::class, 'verCarrito']);
        Route::get('/pedidos', [MenuController::class, 'verCarrito']); // Agrega tus rutas reales aquí
        Route::post('/carrito/agregar/{id}', [MenuController::class, 'agregarAlCarrito']);
        Route::post('/carrito/confirmar', [MenuController::class, 'confirmarPedido']);
    });

    // === ZONA DE COCINA ===
    Route::middleware('role:cocinero')->group(function () {
        Route::get('/cocina', [CocinaController::class, 'index']);
        Route::post('/cocina/completar/{id}', [CocinaController::class, 'completar']);

        Route::prefix('cocinero')->group(function () {
            Route::resource('platillos', AdminPlatilloController::class);
        });
        Route::get('/cocina', [CocinaController::class, 'index']);
        Route::post('/cocina/completar/{id}', [CocinaController::class, 'completar']);

        Route::prefix('cocinero')->group(function () {
            Route::resource('platillos', AdminPlatilloController::class);
            Route::get('/insumos/comprar', [AdminInsumoController::class, 'comprar'])->name('insumos.comprar');
            Route::post('/insumos/comprar', [AdminInsumoController::class, 'guardarCompra'])->name('insumos.guardarCompra');
            Route::post('/insumos/{id}/reset', [AdminInsumoController::class, 'resetStock'])->name('insumos.reset');
            Route::resource('insumos', AdminInsumoController::class); // <-- ¡Línea nueva!
        });
    });
});
// ================================================================

// 3. Cargar las rutas internas de Login y Registro de Breeze
require __DIR__.'/auth.php';