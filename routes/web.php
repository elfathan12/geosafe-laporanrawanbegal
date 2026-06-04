<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MapController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\JalurRawanController;
use App\Http\Controllers\LaporanPublikController;
use App\Http\Controllers\AdminPersetujuanController;

// --- Rute Publik ---
Route::get('/', [MapController::class, 'home']);
Route::get('/peta', [MapController::class, 'index']);
Route::get('/lapor', [LaporanPublikController::class, 'create'])->name('lapor.create');
Route::post('/lapor', [LaporanPublikController::class, 'store'])->name('lapor.store');

// --- Rute Autentikasi (Login) ---
Route::get('/login', [AuthController::class, 'login'])->name('login')->middleware('guest');
Route::post('/login', [AuthController::class, 'authenticate']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// --- Rute Admin (Dilindungi Middleware Auth) ---
Route::middleware('auth')->group(function () {
    Route::get('/persetujuan', [AdminPersetujuanController::class, 'index'])->name('admin.persetujuan');
Route::patch('/persetujuan/{id}/approve', [AdminPersetujuanController::class, 'approve'])->name('admin.approve');
Route::delete('/persetujuan/{id}/reject', [AdminPersetujuanController::class, 'reject'])->name('admin.reject');
    
    // Halaman Dashboard
    Route::get('/dashboard', function () {
        return view('admin.dashboard');
    })->name('dashboard');

    // Rute CRUD Jalur Rawan
    Route::resource('jalur', JalurRawanController::class);

});