<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class Buku extends Model
{
    use HasFactory;

    protected $fillable = [
        'judul',
        'isbn',
        'penulis',
        'stok',
        'kategori_id',
        'cover_buku',
        'deskripsi',
    ];

    /**
     * Relasi Many-to-One: Buku termasuk dalam satu Kategori.
     */
    public function kategori(): BelongsTo
    {
        return $this->belongsTo(Kategori::class);
    }

    /**
     * Relasi One-to-Many: Satu Buku bisa memiliki banyak Transaksi.
     */
    public function transaksis(): HasMany
    {
        return $this->hasMany(Transaksi::class);
    }

    /**
     * Relasi One-to-Many: Satu Buku bisa memiliki banyak Peminjaman.
     */
    public function peminjamans(): HasMany
    {
        return $this->hasMany(Peminjaman::class);
    }

    /**
     * Mendapatkan URL cover buku.
     *
     * Logika:
     * - Jika kolom `cover_buku` kosong => kembalikan asset default
     * - Jika berisi absolute URL => kembalikan langsung
     * - Jika file ada di disk `public` (storage/app/public) => kembalikan Storage::url()
     * - Jika file ada di public path => kembalikan asset()
     * - Jika tidak ditemukan => kembalikan asset default
     *
     * Gunakan di view sebagai: $buku->cover_url
     */
    public function getCoverUrlAttribute(): string
    {
        if (empty($this->cover_buku)) {
            // fallback to a placeholder image (no local default provided)
            return 'https://via.placeholder.com/150x220?text=No+Cover';
        }

        // Jika sudah absolute URL
        if (filter_var($this->cover_buku, FILTER_VALIDATE_URL)) {
            return $this->cover_buku;
        }

        // Jika file ada di storage/app/public
        $storagePath = ltrim(preg_replace('#^storage/#', '', $this->cover_buku), '/');
        if ($storagePath && Storage::disk('public')->exists($storagePath)) {
            return asset('storage/' . $storagePath);
        }

        // Jika file ada langsung di public/ (mis. 'images/..')
        if (file_exists(public_path($this->cover_buku))) {
            return asset($this->cover_buku);
        }

        // fallback
        return 'https://via.placeholder.com/150x220?text=No+Cover';
    }
}
