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
});


/*
|--------------------------------------------------------------------------
| ROUTE MANAJEMEN DATA (Petugas & Admin) - PRIORITAS TINGGI UNTUK BUKU CRUD
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'verified'])->group(function () {

    // BUKU: CRUD Penuh (route create, store, edit, update, destroy)
    // DIDAFTARKAN MANUAL AGAR TIDAK KONFLIK
    Route::prefix('admin')->middleware(['auth', 'verified', 'role:admin'])->group(function () {
        Route::get('buku/create', [BukuController::class, 'create'])->name('admin.buku.create');
        Route::post('buku', [BukuController::class, 'store'])->name('admin.buku.store');
        Route::get('buku/{buku}/edit', [BukuController::class, 'edit'])->name('admin.buku.edit');
        Route::put('buku/{buku}', [BukuController::class, 'update'])->name('admin.buku.update');
        Route::delete('buku/{buku}', [BukuController::class, 'destroy'])->name('admin.buku.destroy');
    });

    // KATEGORI: CRUD
    Route::resource('kategori', KategoriController::class)->middleware('can:manage-kategori');

    // ANGGOTA: Manajemen Anggota
    Route::resource('anggota', AnggotaController::class)->middleware('can:manage-anggota');
    Route::post('anggota/{anggota}/toggle-status', [AnggotaController::class, 'toggleStatus'])->name('anggota.toggleStatus')->middleware('can:manage-anggota');

    // PEMINJAMAN: CRUD Admin (Index, Show, Edit, Update, Destroy)
    Route::resource('peminjaman', PeminjamanController::class)->except(['create', 'store'])->middleware('can:read-peminjaman');

    // PENGEMBALIAN: CRUD Admin
    Route::resource('pengembalian', PengembalianController::class)->middleware('can:read-pengembalian');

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