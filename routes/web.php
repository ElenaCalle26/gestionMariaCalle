<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\Admin\UserController as AdminUserController;

/*
|--------------------------------------------------------------------------
| REDIRECCIÓN INICIAL
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return redirect('/login');
});

/*
|--------------------------------------------------------------------------
| AUTENTICACIÓN
|--------------------------------------------------------------------------
*/

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

/*
|--------------------------------------------------------------------------
| RUTAS PROTEGIDAS
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->group(function () {

    // DASHBOARD ADMIN
    Route::get('/admin/dashboard', [AdminController::class, 'index'])
        ->middleware('admin')
        ->name('admin.dashboard');

    // CRUD USUARIOS ADMIN
    Route::middleware(['auth', 'admin'])->group(function () {

        Route::get('/admin/users', [AdminUserController::class, 'index'])
            ->name('admin.users');

        Route::get('/admin/users/create', [AdminUserController::class, 'create'])
            ->name('admin.users.create');

        Route::post('/admin/users', [AdminUserController::class, 'store'])
            ->name('admin.users.store');

        Route::get('/admin/users/{id}/edit', [AdminUserController::class, 'edit'])
            ->name('admin.users.edit');

        Route::put('/admin/users/{id}', [AdminUserController::class, 'update'])
            ->name('admin.users.update');

        Route::delete('/admin/users/{id}', [AdminUserController::class, 'destroy'])
            ->name('admin.users.destroy');
    });

    // PERFIL USUARIO (SIN CONTROLLER PARA EVITAR ERROR)
    Route::get('/profile', function () {
        return view('user.profile');
    })->name('user.profile');

});