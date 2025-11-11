<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Kategori extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama',
        'jumlah_buku'
    ];

    /**
     * Relasi 1-ke-Banyak: Satu Kategori memiliki banyak Buku.
     */
    public function bukus(): HasMany
    {
        return $this->hasMany(Buku::class);
    }

    /**
     * Accessor untuk mendapatkan jumlah buku secara otomatis
     */
    public function getJumlahBukuAttribute()
    {
        return $this->bukus()->count();
    }
}
