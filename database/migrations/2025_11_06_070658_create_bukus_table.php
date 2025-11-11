gas<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('bukus', function (Blueprint $table) {
            $table->id();
            
            // Kolom utama buku
            $table->string('judul', 255);
            $table->string('penulis', 150);
            $table->string('isbn', 20)->unique(); // KOLOM YANG HILANG
            $table->integer('stok')->default(0); // Stok minimal 0
            $table->string('cover_buku')->nullable(); // Path untuk cover buku
            
            // Foreign Key ke tabel kategoris
            $table->foreignId('kategori_id')->constrained('kategoris')->onDelete('cascade');
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bukus');
    }
};
