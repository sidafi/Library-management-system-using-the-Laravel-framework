# TODO: Tambahkan Akses untuk Role Mahasiswa

## Tugas Utama

1. Tambahkan kategori pada role anggota/mahasiswa, tapi hanya bisa di read (R) saja
2. Tambahkan juga manajemen anggota pada role anggota/mahasiswa dan bisa di CRUD (dengan catatan: hanya bisa CRUD di data/profile mahasiswa tersebut), jadi list yang ditampilkan hanya profile dari mahasiswa tersebut saja yang ditampilkan
3. Tambahkan manajemen peminjaman pada role anggota/mahasiswa tapi hanya bisa CREATE saja, agar mahasiswa dapat membuat sebuah request peminjaman

## Langkah-Langkah Implementasi

### 1. Update Permissions di PerpustakaanSeeder.php

-   Tambahkan permission 'read-kategori' untuk mahasiswa (sudah ada, verifikasi).
-   Tambahkan permission 'manage-own-profile' untuk CRUD profil sendiri.
-   Pastikan 'create-peminjaman' sudah ada untuk mahasiswa.

### 2. Update Routes di web.php

-   Tambahkan route untuk mahasiswa melihat kategori (read only).
-   Tambahkan route untuk mahasiswa mengelola profil sendiri (index, edit, update - hanya untuk diri sendiri).
-   Pastikan route peminjaman create sudah ada untuk mahasiswa.

### 3. Update Controllers

-   KategoriController: Pastikan index bisa diakses mahasiswa dengan read-kategori.
-   AnggotaController atau ProfileController: Tambahkan method untuk mahasiswa melihat dan edit profil sendiri.
-   PeminjamanController: Pastikan create hanya untuk mahasiswa, tanpa edit/delete.

### 4. Update Views

-   Buat view untuk mahasiswa melihat kategori (read only).
-   Buat view untuk mahasiswa melihat dan edit profil sendiri.
-   Pastikan view peminjaman create untuk mahasiswa.

### 5. Update Navigation

-   Tambahkan menu kategori dan manajemen anggota di navigation untuk mahasiswa (dengan akses terbatas).

### 6. Testing

-   Login sebagai mahasiswa: Test akses read kategori, CRUD profil sendiri, create peminjaman.

## Approved Plan

1. Update resources/views/layouts/navigation.blade.php: Add link for peminjaman create for can:create-peminjaman, and in responsive nav.

2. Update app/Http/Controllers/PeminjamanController.php: In store method, if user is mahasiswa, create Transaksi with status 'pending' instead of Peminjaman.

3. Update resources/views/peminjaman/create.blade.php: Change header to 'Ajukan Peminjaman' and button to 'Ajukan Peminjaman' for mahasiswa.

Dependent Files to be edited: navigation.blade.php, PeminjamanController.php, create.blade.php.

Followup steps: Test login as mahasiswa, check access to kategori (read), own profile (CRUD), and peminjaman create (creates request).

## Completed Steps

-   [x] Updated navigation.blade.php: Added "Ajukan Peminjaman" link for can:create-peminjaman in desktop and responsive nav.

-   [x] Updated PeminjamanController.php: Modified store method to create Transaksi with 'pending' status for mahasiswa, redirect to dashboard with success message.

-   [x] Updated create.blade.php: Changed header and button text based on role, cancel link to dashboard for mahasiswa.
