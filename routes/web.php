<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\AdminQueueController;
use App\Http\Controllers\OperatorController;
use App\Http\Controllers\KioskController;
use App\Http\Controllers\DisplayController;

// Halaman Utama
Route::redirect('/', '/login');

// ===== PUBLIC ROUTES =====
// Kiosk (publik, tanpa login)
Route::get('/kiosk', [KioskController::class, 'index'])->name('kiosk.index');
Route::post('/kiosk/take', [KioskController::class, 'take'])->name('kiosk.take');
Route::get('/kiosk/check-status', [KioskController::class, 'checkStatus'])->name('kiosk.checkStatus');
Route::post('/kiosk/status-result', [KioskController::class, 'statusResult'])->name('kiosk.statusResult');

// Display (publik, tanpa login)
Route::get('/display', [DisplayController::class, 'index'])->name('display.index');
Route::get('/display/dashboard', [DisplayController::class, 'dashboard'])->name('display.dashboard');

// API Routes (publik)
Route::post('/api/take-queue', [DisplayController::class, 'takeQueue'])->name('api.take-queue');
Route::get('/api/queue-data', [DisplayController::class, 'getQueueData'])->name('api.queue-data');

// ===== AUTH ROUTES =====
Route::get('/login', [LoginController::class, 'create'])->name('login');
Route::post('/login', [LoginController::class, 'store'])->name('login.store');
Route::get('/register', [RegisterController::class, 'create'])->name('register');
Route::post('/register', [RegisterController::class, 'store'])->name('register.store');

// Logout
Route::post('/logout', [LoginController::class, 'destroy'])->name('logout')->middleware('auth');

// ===== USER ROUTES =====
Route::middleware('auth')->group(function () {
    Route::get('/user/dashboard', 'App\Http\Controllers\UserController@dashboard')->name('user.dashboard');
    Route::post('/user/take-queue', 'App\Http\Controllers\UserController@takeQueue')->name('user.takeQueue');
});

// ===== ADMIN ROUTES =====
Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');

    // Operator Dashboard untuk Admin (Memanggil Antrian)
    Route::get('/operator/dashboard', [OperatorController::class, 'index'])->name('operator.dashboard');
    Route::post('/operator/call-next', [OperatorController::class, 'callNext'])->name('operator.callNext');
    Route::post('/operator/recall', [OperatorController::class, 'recall'])->name('operator.recall');
    Route::post('/operator/mark-served', [OperatorController::class, 'markServed'])->name('operator.markServed');
    Route::post('/operator/skip', [OperatorController::class, 'skip'])->name('operator.skip');
    Route::post('/operator/add-queue', [OperatorController::class, 'addQueue'])->name('operator.addQueue');

    // Users
    Route::get('/admin/users', [UserController::class, 'index'])->name('admin.users.index');
    Route::post('/admin/users', [UserController::class, 'store'])->name('admin.users.store');
    Route::get('/admin/users/create', [UserController::class, 'create'])->name('admin.users.create');
    Route::get('/admin/users/{user}/edit', [UserController::class, 'edit'])->name('admin.users.edit');
    Route::put('/admin/users/{user}', [UserController::class, 'update'])->name('admin.users.update');
    Route::delete('/admin/users/{user}', [UserController::class, 'destroy'])->name('admin.users.destroy');

    // Services
    Route::get('/admin/services', [ServiceController::class, 'index'])->name('admin.services.index');
    Route::post('/admin/services', [ServiceController::class, 'store'])->name('admin.services.store');
    Route::put('/admin/services/{service}', [ServiceController::class, 'update'])->name('admin.services.update');
    Route::delete('/admin/services/{service}', [ServiceController::class, 'destroy'])->name('admin.services.destroy');

    // Queues
    Route::get('/admin/queues', [AdminQueueController::class, 'index'])->name('admin.queues.index');
    Route::post('/admin/queues/reset', [AdminQueueController::class, 'reset'])->name('admin.queues.reset');
});
