<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Jalankan migrasi.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Field profil anggota (Mahasiswa)
            $table->string('nim', 15)->nullable()->unique()->after('email');
            $table->string('program_studi', 100)->nullable()->after('nim');
            $table->string('kontak', 20)->nullable()->after('program_studi');
            $table->boolean('status_aktif')->default(true)->after('kontak');
        });
    }

    /**
     * Balikkan migrasi.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Hapus kolom yang ditambahkan saat rollback
            $table->dropColumn(['nim', 'program_studi', 'kontak', 'status_aktif']);
        });
    }
};