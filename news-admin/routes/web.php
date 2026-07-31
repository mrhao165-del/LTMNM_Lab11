<?php

use App\Http\Controllers\Admin\DanhMucController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\TinTucAdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\TinTucController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', [TinTucController::class, 'index'])->name('home');
Route::get('/tin/{slug}', [TinTucController::class, 'show'])->name('tin.show');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'create'])->name('login');
    Route::post('/login', [AuthController::class, 'store'])->name('login.store');
});
Route::post('/logout', [AuthController::class, 'destroy'])->middleware('auth')->name('logout');

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', fn () => redirect()->route('admin.dashboard'))->name('home');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('danhmuc', DanhMucController::class)->except('show');
    Route::resource('tin', TinTucAdminController::class)->except('show');
    Route::post('tin/{id}/restore', [TinTucAdminController::class, 'restore'])->name('tin.restore');
    Route::delete('tin/{id}/force', [TinTucAdminController::class, 'forceDelete'])->name('tin.force-delete');
    Route::delete('gallery/{image}', [TinTucAdminController::class, 'destroyImage'])->name('gallery.destroy');
});
