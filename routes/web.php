<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ComplaintController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ComplaintAdminController;
use App\Http\Controllers\Admin\CategoryAdminController;

/*
|--------------------------------------------------------------------------
| Alur Publik / Mahasiswa
|--------------------------------------------------------------------------
*/
Route::get('/', [ComplaintController::class, 'home'])->name('home');
Route::get('/lapor', [ComplaintController::class, 'create'])->name('complaints.create');
Route::post('/lapor', [ComplaintController::class, 'store'])->name('complaints.store');
Route::get('/lapor/sukses/{ticket_number}', [ComplaintController::class, 'success'])->name('complaints.success');
Route::get('/tracking', [ComplaintController::class, 'track'])->name('complaints.track');

// Fallback penyajian foto bukti saat symlink public/storage tidak tersedia di shared hosting
Route::get('/storage/{folder}/{filename}', function (string $folder, string $filename) {
    $safeName = basename($filename);
    $path = storage_path("app/public/{$folder}/{$safeName}");

    if (! is_file($path)) {
        abort(404);
    }

    return response()->file($path);
})->whereIn('folder', ['complaints', 'handlings'])->name('storage.public.fallback');

/*
|--------------------------------------------------------------------------
| Autentikasi Pengguna & Admin
|--------------------------------------------------------------------------
*/
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

/*
|--------------------------------------------------------------------------
| Panel Administrator Sarpras
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    
    // Manajemen Tiket Pengaduan
    Route::get('/pengaduan', [ComplaintAdminController::class, 'index'])->name('complaints.index');
    Route::get('/pengaduan/{id}', [ComplaintAdminController::class, 'show'])->name('complaints.show');
    Route::post('/pengaduan/{id}/status', [ComplaintAdminController::class, 'updateStatus'])->name('complaints.updateStatus');
    Route::delete('/pengaduan/{id}', [ComplaintAdminController::class, 'destroy'])->name('complaints.destroy');

    // Manajemen Kategori Fasilitas
    Route::get('/kategori', [CategoryAdminController::class, 'index'])->name('categories.index');
    Route::post('/kategori', [CategoryAdminController::class, 'store'])->name('categories.store');
    Route::put('/kategori/{id}', [CategoryAdminController::class, 'update'])->name('categories.update');
    Route::delete('/kategori/{id}', [CategoryAdminController::class, 'destroy'])->name('categories.destroy');
});
