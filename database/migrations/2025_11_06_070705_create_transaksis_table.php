<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Jalankan migrasi (Membuat tabel transaksis).
     */
    public function up(): void
    {
        Schema::create('transaksis', function (Blueprint $table) {
            $table->id();
            
            // Relasi ke tabel User (Anggota)
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            
            // Relasi ke tabel Buku
            $table->foreignId('buku_id')->constrained('bukus')->onDelete('cascade');
            
            // Tanggal Transaksi
            $table->timestamp('tanggal_pinjam')->nullable();
            $table->timestamp('tanggal_kembali')->nullable(); // Tanggal pengembalian aktual
            
            // Status dan Petugas
            $table->enum('status', ['pending', 'dipinjam', 'dikembalikan'])->default('pending'); // Kolom 'status' yang dicari
            $table->foreignId('petugas_id')->nullable()->constrained('users'); // Petugas yang memproses (nullable jika Mahasiswa request sendiri)

            $table->timestamps();
        });
    }

    /**
     * Balikkan migrasi (Menghapus tabel transaksis).
     */
    public function down(): void
    {
        Schema::dropIfExists('transaksis');
    }
};