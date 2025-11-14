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
        // 'jumlah_buku' kept for backward compatibility but not required
    ];

    /**
     * Relasi 1-ke-Banyak: Satu Kategori memiliki banyak Buku.
     */
    public function bukus(): HasMany
    {
        return $this->hasMany(Buku::class);
    }

    /**
     * Accessor untuk mendapatkan jumlah buku.
     * Preferensi: jika kolom 'jumlah_buku' pada tabel ada (diisi manual), kembalikan nilai itu.
     * Jika NULL, fallback ke perhitungan relasi bukus()->count().
     *
     * @param  mixed $value
     * @return int
     */
    /**
     * Jumlah total buku dalam kategori (sum stok dari semua buku di kategori ini).
     * Selalu dihitung dinamis dari relasi buku sehingga tidak perlu mengisi manual saat membuat kategori.
     */
    public function getJumlahBukuAttribute()
    {
        // Jika model sudah memiliki agregat loaded oleh withSum('bukus', 'stok'), gunakan itu
        if (array_key_exists('bukus_sum_stok', $this->attributes) && !is_null($this->attributes['bukus_sum_stok'])) {
            return (int) $this->attributes['bukus_sum_stok'];
        }

        return (int) $this->bukus()->sum('stok');
    }

    /**
     * Jumlah judul (jumlah record buku) dalam kategori.
     */
    public function getJumlahJudulAttribute()
    {
        if (array_key_exists('bukus_count', $this->attributes) && !is_null($this->attributes['bukus_count'])) {
            return (int) $this->attributes['bukus_count'];
        }

        return (int) $this->bukus()->count();
    }
}
