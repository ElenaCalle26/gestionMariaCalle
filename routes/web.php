<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\UserController;

/*
|--------------------------------------------------------------------------
| REDIRECCIÓN INICIAL
|--------------------------------------------------------------------------
*/

// Cuando entren a "/" los manda al login
Route::get('/', function () {
    return redirect('/login');
});

/*
|--------------------------------------------------------------------------
| AUTENTICACIÓN
|--------------------------------------------------------------------------
*/

// MOSTRAR LOGIN
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');

// PROCESAR LOGIN
Route::post('/login', [AuthController::class, 'login']);

// LOGOUT
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

/*
|--------------------------------------------------------------------------
| RUTAS PROTEGIDAS
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->group(function () {

    /*
    |--------------------------------------------------------------------------
    | ADMIN (SOLO ADMIN)
    |--------------------------------------------------------------------------
    */

    Route::get('/admin/dashboard', [AdminController::class, 'index'])
        ->middleware('admin')
        ->name('admin.dashboard');

    Route::post('/admin/users', [AdminController::class, 'store'])
        ->middleware('admin')
        ->name('admin.users.store');

    Route::delete('/admin/users/{user}', [AdminController::class, 'destroy'])
        ->middleware('admin')
        ->name('admin.users.destroy');

    /*
    |--------------------------------------------------------------------------
    | USUARIO NORMAL
    |--------------------------------------------------------------------------
    */

    Route::get('/profile', [UserController::class, 'index'])
        ->name('user.profile');

});