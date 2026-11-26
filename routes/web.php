<?php

use App\Http\Controllers\TicketController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('tickets.index'));

// Daftar seluruh tiket (dengan dukungan pencarian, filter kategori, & pagination)
Route::get('/tickets', [TicketController::class, 'index'])
    ->name('tickets.index');

// Form pembuatan tiket baru (Pertemuan 4 - Create)
Route::get('/tickets/create', [TicketController::class, 'create'])
    ->name('tickets.create');

// Simpan tiket baru ke database (Pertemuan 4 - Store)
Route::post('/tickets', [TicketController::class, 'store'])
    ->name('tickets.store');

// Detail satu tiket berdasarkan ID (Route Model Binding)
Route::get('/tickets/{ticket}', [TicketController::class, 'show'])
    ->name('tickets.show');

// Halaman profil pelapor dari Pertemuan 1 (tetap dipertahankan)
Route::get('/profil-pelapor', [TicketController::class, 'profil'])
    ->name('tickets.profil');
