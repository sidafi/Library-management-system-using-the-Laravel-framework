<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Transaksi extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'buku_id',
        'tanggal_pinjam', // Riwayat transaksi disimpan lengkap [cite: 72]
        'tanggal_kembali', // Riwayat transaksi disimpan lengkap [cite: 72]
        'status', // Status (pending, dipinjam, dikembalikan) [cite: 72]
        'petugas_id', // Opsional: mencatat petugas yang memproses
    ];

    protected $casts = [
        'tanggal_pinjam' => 'datetime',
        'tanggal_kembali' => 'datetime',
    ];

    /**
     * Relasi Many-to-One: Transaksi dimiliki oleh satu User (Anggota).
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relasi Many-to-One: Transaksi melibatkan satu Buku.
     */
    public function buku(): BelongsTo
    {
        return $this->belongsTo(Buku::class);
    }

    /**
     * Relasi Many-to-One: Transaksi diproses oleh satu Petugas (jika ada).
     */
    public function petugas(): BelongsTo
    {
        // Petugas juga merupakan User, jadi relasinya ke model User
        return $this->belongsTo(User::class, 'petugas_id');
    }
}