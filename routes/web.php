<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {

    // Perfil
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Usuarios
    Route::get('/usuarios', [UserController::class, 'index'])->name('usuarios.index');
    Route::get('/usuarios/{usuario}/edit', [UserController::class, 'edit'])->name('usuarios.edit');
    Route::patch('/usuarios/{usuario}', [UserController::class, 'update'])->name('usuarios.update');


    Route::get('/clientes', [\App\Http\Controllers\ClienteController::class, 'index'])
        ->name('clientes.index');

    // Crear y editar → accesible para cualquier usuario autenticado
    Route::get('/clientes/create', [\App\Http\Controllers\ClienteController::class, 'create'])
        ->name('clientes.create');

    Route::post('/clientes', [\App\Http\Controllers\ClienteController::class, 'store'])
        ->name('clientes.store');

    Route::get('/clientes/{cliente}/edit', [\App\Http\Controllers\ClienteController::class, 'edit'])
        ->name('clientes.edit');

    Route::patch('/clientes/{cliente}', [\App\Http\Controllers\ClienteController::class, 'update'])
        ->name('clientes.update');

    // Eliminar → solo Admin
    Route::middleware('role:Admin')->group(function () {
        Route::delete('/clientes/{cliente}', [\App\Http\Controllers\ClienteController::class, 'destroy'])
            ->name('clientes.destroy');
    });


    Route::get('/empleados', [\App\Http\Controllers\EmpleadoController::class, 'index'])
        ->name('empleados.index');

    Route::get('/empleados/create', [\App\Http\Controllers\EmpleadoController::class, 'create'])
        ->name('empleados.create');

    Route::post('/empleados', [\App\Http\Controllers\EmpleadoController::class, 'store'])
        ->name('empleados.store');

    Route::get('/empleados/{empleado}/edit', [\App\Http\Controllers\EmpleadoController::class, 'edit'])
        ->name('empleados.edit');

    Route::patch('/empleados/{empleado}', [\App\Http\Controllers\EmpleadoController::class, 'update'])
        ->name('empleados.update');

    Route::delete('/empleados/{empleado}', [\App\Http\Controllers\EmpleadoController::class, 'destroy'])
        ->name('empleados.destroy');


    Route::get('/productos', [\App\Http\Controllers\ProductoController::class, 'index'])
        ->name('productos.index');

    Route::get('/productos/create', [\App\Http\Controllers\ProductoController::class, 'create'])
        ->name('productos.create');

    Route::post('/productos', [\App\Http\Controllers\ProductoController::class, 'store'])
        ->name('productos.store');

    Route::get('/productos/{producto}/edit', [\App\Http\Controllers\ProductoController::class, 'edit'])
        ->name('productos.edit');

    Route::patch('/productos/{producto}', [\App\Http\Controllers\ProductoController::class, 'update'])
        ->name('productos.update');

    Route::delete('/productos/{producto}', [\App\Http\Controllers\ProductoController::class, 'destroy'])
        ->name('productos.destroy');


    Route::get('/proveedores', [\App\Http\Controllers\ProveedorController::class, 'index'])
        ->name('proveedores.index');

    Route::get('/proveedores/create', [\App\Http\Controllers\ProveedorController::class, 'create'])
        ->name('proveedores.create');

    Route::post('/proveedores', [\App\Http\Controllers\ProveedorController::class, 'store'])
        ->name('proveedores.store');

    Route::get('/proveedores/{proveedor}/edit', [\App\Http\Controllers\ProveedorController::class, 'edit'])
        ->name('proveedores.edit');

    Route::patch('/proveedores/{proveedor}', [\App\Http\Controllers\ProveedorController::class, 'update'])
        ->name('proveedores.update');

    Route::delete('/proveedores/{proveedor}', [\App\Http\Controllers\ProveedorController::class, 'destroy'])
        ->name('proveedores.destroy');


    Route::get('/facturas', [\App\Http\Controllers\FacturaController::class, 'index'])
        ->name('facturas.index');

    Route::get('/facturas/create', [\App\Http\Controllers\FacturaController::class, 'create'])
        ->name('facturas.create');

    Route::post('/facturas', [\App\Http\Controllers\FacturaController::class, 'store'])
        ->name('facturas.store');

    Route::get('/facturas/{factura}/edit', [\App\Http\Controllers\FacturaController::class, 'edit'])
        ->name('facturas.edit');

    Route::patch('/facturas/{factura}', [\App\Http\Controllers\FacturaController::class, 'update'])
        ->name('facturas.update');

    Route::delete('/facturas/{factura}', [\App\Http\Controllers\FacturaController::class, 'destroy'])
        ->name('facturas.destroy');
});

require __DIR__.'/auth.php';
