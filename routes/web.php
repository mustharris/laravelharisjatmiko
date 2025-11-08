<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

use App\Http\Controllers\Admin\Auth\LoginController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\BerandaController;

use App\Http\Controllers\DataDiriController;

use App\Http\Controllers\AktivitasController;
use App\Http\Controllers\KontakController;


Route::get('/', [BerandaController::class, 'index'])->name('beranda');


Route::get('/datadiri', [DataDiriController::class, 'index'])->name('datadiri');

Route::resource('aktivitas', AktivitasController::class)
    ->parameters(['aktivitas' => 'aktivitas'])
    ->names([
        'index' => 'aktivitas',
        'create' => 'aktivitas.create',
        'store' => 'aktivitas.store',
        'edit' => 'aktivitas.edit',
        'update' => 'aktivitas.update',
        'destroy' => 'aktivitas.destroy',
    ]);

Route::get('/kontak', [KontakController::class, 'index'])->name('kontak');


// Admin route group
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->name('login.submit');

    Route::middleware([\App\Http\Middleware\Authenticate::class])->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        Route::resource('users', \App\Http\Controllers\Admin\UserController::class)
            ->parameters(['users' => 'id'])
            ->names([
                'index' => 'users.index',
                'create' => 'users.create',
                'store' => 'users.store',
                'edit' => 'users.edit',
                'update' => 'users.update',
                'destroy' => 'users.destroy',
            ]);
    });
});

// Rute Logout Admin
Route::post('/admin/logout', function (Request $request) {
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return redirect('/admin/login')->with('success', 'Anda telah logout.');
})->name('admin.logout');
