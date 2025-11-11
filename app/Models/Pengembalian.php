<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pengembalian extends Model
{
    use HasFactory;

    protected $fillable = [
        'peminjaman_id',
        'tanggal_pengembalian',
        'denda',
        'status',
        'catatan',
    ];

    protected $casts = [
        'tanggal_pengembalian' => 'date',
        'denda' => 'integer',
    ];

    /**
     * Relasi Many-to-One: Pengembalian dimiliki oleh satu Peminjaman.
     */
    public function peminjaman(): BelongsTo
    {
        return $this->belongsTo(Peminjaman::class);
    }
}
