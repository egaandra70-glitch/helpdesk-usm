<?php

use App\Http\Controllers\TicketController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('tickets.index'));

// Daftar seluruh tiket (pencarian, filter kategori & status, pagination)
Route::get('/tickets', [TicketController::class, 'index'])
    ->name('tickets.index');

// Form pembuatan tiket baru (Pertemuan 4 - Create)
Route::get('/tickets/create', [TicketController::class, 'create'])
    ->name('tickets.create');

// Simpan tiket baru ke database (Pertemuan 4 - Store)
Route::post('/tickets', [TicketController::class, 'store'])
    ->name('tickets.store');

// Detail satu tiket berdasarkan ID (Pertemuan 3 - Show)
Route::get('/tickets/{ticket}', [TicketController::class, 'show'])
    ->name('tickets.show');

// Form edit tiket (Pertemuan 5 - Edit)
Route::get('/tickets/{ticket}/edit', [TicketController::class, 'edit'])
    ->name('tickets.edit');

// Perbarui data tiket di database (Pertemuan 5 - Update)
Route::put('/tickets/{ticket}', [TicketController::class, 'update'])
    ->name('tickets.update');

// Hapus tiket dari database (Pertemuan 5 - Destroy)
Route::delete('/tickets/{ticket}', [TicketController::class, 'destroy'])
    ->name('tickets.destroy');

// Halaman profil pelapor dari Pertemuan 1 (tetap dipertahankan)
Route::get('/profil-pelapor', [TicketController::class, 'profil'])
    ->name('tickets.profil');
