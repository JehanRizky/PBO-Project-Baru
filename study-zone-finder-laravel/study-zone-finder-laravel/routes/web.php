<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RoomController;

// Halaman Depan (Daftar Ruangan)
Route::get('/', [RoomController::class, 'index']);
Route::get('/rooms', [RoomController::class, 'index']);

// Halaman Detail Ruangan
Route::get('/rooms/{id}', [RoomController::class, 'show']);

// Halaman Login
Route::get('/login', [RoomController::class, 'loginPage'])->name('login');

// --- AREA ADMIN ---
// Membuka Dashboard Admin
Route::get('/admin/rooms', [RoomController::class, 'adminIndex']);

// Membuka Form Tambah
Route::get('/admin/rooms/create', [RoomController::class, 'create']);

// Membuka Form Edit
Route::get('/admin/rooms/{id}/edit', [RoomController::class, 'edit']);

// Proses Login (Menerima data dari form)
Route::post('/login', [RoomController::class, 'loginProcess']);

// Proses Logout
Route::post('/logout', [RoomController::class, 'logout']);

// --- JALUR PROSES DATA (ADMIN) ---

// Proses Simpan Ruangan Baru
Route::post('/admin/rooms/store', [RoomController::class, 'store']);

// Proses Update Ruangan (PENTING: Form blade temanmu pakai POST biasa)
Route::post('/admin/rooms/{id}/update', [RoomController::class, 'update']);

// Proses Hapus Ruangan
Route::post('/admin/rooms/{id}/delete', [RoomController::class, 'destroy']);

// Fitur Mahasiswa
Route::post('/rooms/{id}/use', [RoomController::class, 'useRoom']);
Route::post('/rooms/{id}/finish', [RoomController::class, 'finishRoom']);