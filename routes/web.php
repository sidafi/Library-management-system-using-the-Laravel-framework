<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\TransaksiController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\AnggotaController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\PeminjamanController;
use App\Http\Controllers\PengembalianController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| ROUTE HALAMAN UTAMA (REDIRECT)
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return redirect()->route('dashboard');
})->middleware(['auth']);


/*
|--------------------------------------------------------------------------
| ROUTE UMUM (Semua User Terautentikasi dan Terverifikasi)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'verified'])->group(function () {
    // DASHBOARD
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // BUKU: Akses Read (index dan show)
    Route::get('buku', [BukuController::class, 'index'])->name('buku.index');
    Route::get('buku/{buku}', [BukuController::class, 'show'])->name('buku.show');

    // PEMINJAMAN: Request hanya oleh Mahasiswa
    Route::post('peminjaman/request', [TransaksiController::class, 'requestPinjam'])->name('peminjaman.request');

    // PEMINJAMAN: Create untuk Mahasiswa (Menggunakan Controller Peminjaman)
    Route::get('peminjaman/create', [PeminjamanController::class, 'create'])->name('peminjaman.create')->middleware('can:create-peminjaman');
    Route::post('peminjaman', [PeminjamanController::class, 'store'])->name('peminjaman.store')->middleware('can:create-peminjaman');

    // PROFIL
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // KATEGORI: Read untuk Mahasiswa
    Route::get('kategori', [KategoriController::class, 'index'])->name('kategori.index')->middleware('can:read-kategori');
    // KATEGORI: Detail (show) - accessible to users with read-kategori
    Route::get('kategori/{kategori}', [KategoriController::class, 'show'])->name('kategori.show')->middleware('can:read-kategori');

    // ANGGOTA: Manajemen Profil Sendiri untuk Mahasiswa
    Route::get('anggota/profile', [AnggotaController::class, 'myProfile'])->name('anggota.myProfile')->middleware('can:manage-own-profile');
    Route::get('anggota/profile/edit', [AnggotaController::class, 'editMyProfile'])->name('anggota.editMyProfile')->middleware('can:manage-own-profile');
    Route::patch('anggota/profile', [AnggotaController::class, 'updateMyProfile'])->name('anggota.updateMyProfile')->middleware('can:manage-own-profile');
});


/*
|--------------------------------------------------------------------------
| ROUTE MANAJEMEN DATA (Petugas & Admin) - PRIORITAS TINGGI UNTUK BUKU CRUD
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'verified'])->group(function () {

    // BUKU: CRUD Penuh (route create, store, edit, update, destroy)
    // DIDAFTARKAN MANUAL AGAR TIDAK KONFLIK
    // Gunakan permission-based middleware agar Admin dan Petugas bisa akses
    Route::prefix('admin')->middleware(['auth', 'verified'])->group(function () {
        Route::get('buku/create', [BukuController::class, 'create'])->name('admin.buku.create')->middleware('can:create-buku');
        Route::post('buku', [BukuController::class, 'store'])->name('admin.buku.store')->middleware('can:create-buku');
        Route::get('buku/{buku}/edit', [BukuController::class, 'edit'])->name('admin.buku.edit')->middleware('can:update-buku');
        Route::put('buku/{buku}', [BukuController::class, 'update'])->name('admin.buku.update')->middleware('can:update-buku');
        Route::delete('buku/{buku}', [BukuController::class, 'destroy'])->name('admin.buku.destroy')->middleware('can:delete-buku');
        Route::get('kategori/create', [KategoriController::class, 'create'])->name('admin.kategori.create')->middleware('can:create-kategori');
        Route::post('kategori', [KategoriController::class, 'store'])->name('admin.kategori.store')->middleware('can:create-kategori');
        Route::get('kategori/{kategori}/edit', [KategoriController::class, 'edit'])->name('admin.kategori.edit')->middleware('can:update-kategori');
        Route::put('kategori/{kategori}', [KategoriController::class, 'update'])->name('admin.kategori.update')->middleware('can:update-kategori');
        Route::delete('kategori/{kategori}', [KategoriController::class, 'destroy'])->name('admin.kategori.destroy')->middleware('can:delete-kategori');
    });

    // KATEGORI: Read-only untuk semua user (index sudah didaftar di group umum)
    // CRUD untuk kategori sudah didaftar di admin prefix dengan individual permissions
    // (tidak perlu resource route di sini karena akan konflik dengan admin routes)

    // ANGGOTA: Manajemen Anggota
    // Read routes (index, show) accessible to roles with 'read-anggota' (e.g., petugas)
    Route::get('anggota', [AnggotaController::class, 'index'])->name('anggota.index')->middleware('can:read-anggota');
    Route::get('anggota/{anggota}', [AnggotaController::class, 'show'])->name('anggota.show')->middleware('can:read-anggota');

    // Management routes (create/edit/delete) require 'manage-anggota'
    Route::get('anggota/create', [AnggotaController::class, 'create'])->name('anggota.create')->middleware('can:manage-anggota');
    Route::post('anggota', [AnggotaController::class, 'store'])->name('anggota.store')->middleware('can:manage-anggota');
    Route::get('anggota/{anggota}/edit', [AnggotaController::class, 'edit'])->name('anggota.edit')->middleware('can:manage-anggota');
    Route::put('anggota/{anggota}', [AnggotaController::class, 'update'])->name('anggota.update')->middleware('can:manage-anggota');
    Route::delete('anggota/{anggota}', [AnggotaController::class, 'destroy'])->name('anggota.destroy')->middleware('can:manage-anggota');

    Route::post('anggota/{anggota}/toggle-status', [AnggotaController::class, 'toggleStatus'])->name('anggota.toggleStatus')->middleware('can:manage-anggota');

    // PEMINJAMAN: CRUD handled in admin prefix with appropriate permissions per route
    // (create/store remain available to mahasiswa via earlier routes)

    // PENGEMBALIAN: CRUD handled in admin prefix with appropriate permissions per route

    // TRANSAKSI LOGIC (Diproses Petugas dan Admin - Approve/Kembalikan)
    Route::get('transaksi', [TransaksiController::class, 'index'])->name('transaksi.index')->middleware('can:manage-transaksi');
    Route::post('transaksi/{transaksi}/approve', [TransaksiController::class, 'approve'])->name('transaksi.approve')->middleware('can:manage-transaksi');
    Route::post('transaksi/{transaksi}/kembalikan', [TransaksiController::class, 'kembalikan'])->name('transaksi.kembalikan')->middleware('can:manage-transaksi');

    // LAPORAN
    Route::get('laporan', [LaporanController::class, 'index'])->name('laporan.index')->middleware('can:read-laporan');
    Route::post('laporan/pdf', [LaporanController::class, 'exportPdf'])->name('laporan.exportPdf')->middleware('can:read-laporan');
    Route::post('laporan/excel', [LaporanController::class, 'exportExcel'])->name('laporan.exportExcel')->middleware('can:read-laporan');
});


/*
|--------------------------------------------------------------------------
| ROUTE KHUSUS ADMIN (Manajemen User & Role)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'verified', 'can:manage-user-role'])->group(function () {
    Route::resource('users', UserController::class);
    Route::resource('roles', RoleController::class);
});

// Route autentikasi dari Laravel Breeze
require __DIR__.'/auth.php';