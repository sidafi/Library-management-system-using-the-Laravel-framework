<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder; // INI HARUS ADA!
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Console\Seeds\WithoutModelEvents; // Ini opsional, tapi pastikan ada jika dideklarasikan

class PerpustakaanSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Definisikan Permissions sesuai Matriks (CRUD)
        $permissions = [
            'create-buku', 'read-buku', 'update-buku', 'delete-buku',
            'create-kategori', 'read-kategori', 'update-kategori', 'delete-kategori',
            'read-anggota', 'manage-anggota', 'manage-transaksi', 'manage-user-role', 'read-laporan',
            'request-peminjaman', 'view-dashboard', 'manage-kategori', // Tambah 'manage-kategori' untuk route
            'create-peminjaman', 'read-peminjaman', 'update-peminjaman', 'delete-peminjaman',
            'create-pengembalian', 'read-pengembalian', 'update-pengembalian', 'delete-pengembalian',
            'manage-own-profile' // Permission untuk mahasiswa mengelola profil sendiri
        ];
        foreach ($permissions as $permission) {
            Permission::findOrCreate($permission);
        }

        // 2. Buat Roles
        $adminRole = Role::findOrCreate('admin');
        $petugasRole = Role::findOrCreate('petugas');
        $mahasiswaRole = Role::findOrCreate('mahasiswa');

        // 3. Assign Permissions ke Roles
        $adminRole->syncPermissions(Permission::all()); // Admin punya semua akses

        $petugasRole->syncPermissions([
            // CRUD Buku, Kategori, Transaksi, Read Laporan, View Dashboard
            'create-buku', 'read-buku', 'update-buku', 'delete-buku',
            'create-kategori', 'read-kategori', 'update-kategori', 'delete-kategori', // Individual permissions untuk CRUD kategori
            'read-anggota', 'manage-transaksi', 'read-laporan', 'view-dashboard',
            'create-peminjaman', 'read-peminjaman', 'update-peminjaman', 'delete-peminjaman', // CRUD Peminjaman
            'create-pengembalian', 'read-pengembalian', 'update-pengembalian', 'delete-pengembalian' // CRUD Pengembalian
        ]);

        // Add read-only anggota access to petugas for viewing member list
        $petugasRole->givePermissionTo('read-anggota');

        $mahasiswaRole->syncPermissions([
            // Read Buku/Kategori, Request Peminjaman, View Dashboard
            'read-buku', 'read-kategori', 'request-peminjaman', 'view-dashboard',
            'create-peminjaman', // Create Peminjaman (request)
            'manage-own-profile' // CRUD profil sendiri
        ]);

        // 4. Buat User Awal (Admin)
        $adminUser = User::firstOrCreate(
            ['email' => 'admin@perpustakaan.com'],
            [
                'name' => 'Super Admin',
                'password' => Hash::make('password123'), 
                'email_verified_at' => now(),
            ]
        );
        $adminUser->syncRoles(['admin']);
    }
}