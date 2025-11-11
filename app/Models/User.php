<?php

namespace App\Models;

// Impor yang dibutuhkan untuk Verifikasi Email, Notifikasi, dan RBAC
use Illuminate\Contracts\Auth\MustVerifyEmail;// Untuk verifikasi email [cite: 9]
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;// Untuk Role-Based Access Control (RBAC) [cite: 10, 122]
use Illuminate\Database\Eloquent\Relations\HasMany;

class User extends Authenticatable implements MustVerifyEmail // Implementasi MustVerifyEmail [cite: 9]
{
    use HasFactory, Notifiable, HasRoles; // Menggunakan HasRoles untuk RBAC

    /**
     * The attributes that are mass assignable.
     * [cite_start]Field ini akan digunakan untuk pendaftaran Mahasiswa/Anggota mandiri [cite: 64]
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'nim', // Profil anggota mencakup NIM [cite: 65]
        'program_studi', // Profil anggota mencakup program studi [cite: 65]
        'kontak', // Profil anggota mencakup kontak [cite: 65]
        'status_aktif', // Status anggota dapat dinonaktifkan oleh admin [cite: 66]
    ];

    /**
     * The attributes that should be hidden for serialization.
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed', // Password di-hash menggunakan bcrypt [cite: 87]
    ];

    /**
     * Relasi One-to-Many: Satu User (Anggota) bisa memiliki banyak Transaksi.
     */
    public function transaksis(): HasMany
    {
        return $this->hasMany(Transaksi::class);
    }

    /**
     * Relasi One-to-Many: Satu User (Anggota) bisa memiliki banyak Peminjaman.
     */
    public function peminjamans(): HasMany
    {
        return $this->hasMany(Peminjaman::class);
    }
}