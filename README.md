# 📚 Library Management System — Sistem Informasi Perpustakaan (Laravel)

Sistem Informasi Perpustakaan berbasis web yang dibangun menggunakan **Laravel Framework**. Aplikasi ini bertujuan untuk memodernisasi pengelolaan buku, anggota, serta transaksi peminjaman dan pengembalian secara digital. Sistem dirancang agar **aman, responsif, dan mudah digunakan** oleh tiga peran utama: **Admin, Petugas, dan Mahasiswa**.

---

## 📌 Ringkasan Singkat

Proyek ini dikembangkan untuk:
- Mengurangi proses manual dalam tata kelola perpustakaan.
- Mencegah duplikasi data dan kesalahan pencatatan.
- Mempermudah pemantauan stok buku dan riwayat transaksi.

Fitur utama mencakup:
- Autentikasi & verifikasi email.
- Role-Based Access Control (RBAC).
- Manajemen buku, anggota, kategori, dan transaksi.
- Dashboard statistik real-time.
- Laporan yang dapat diekspor ke PDF/Excel.

---

## ✅ Fitur Utama

### 🔐 Autentikasi & Registrasi
- Login, Register, Logout menggunakan **Laravel Breeze**.
- Verifikasi email lewat **Mailtrap**.
- Reset/forgot password.

### 📘 Manajemen Buku
- CRUD buku (tambah, ubah, hapus, lihat).
- Upload cover buku.
- Validasi ISBN unik.
- Fitur pencarian dan filter buku.

### 🏷️ Manajemen Kategori
- CRUD kategori buku.
- Relasi 1-to-many antara kategori dan buku.

### 👥 Manajemen Anggota
- Registrasi mandiri oleh Mahasiswa.
- Admin/Petugas dapat menambah, mengubah, atau menghapus anggota.
- Data profil lengkap (NIM, nama, prodi, kontak, email).

### 🔄 Peminjaman & Pengembalian
- Mahasiswa mengajukan permintaan pinjam.
- Petugas menyetujui dan mencatat peminjaman/pengembalian.
- Stok buku otomatis berkurang/bertambah.
- Validasi agar satu anggota tidak meminjam buku yang sama secara bersamaan.

### 📊 Dashboard & Visualisasi
- Statistik jumlah buku, anggota, dan transaksi.
- Notifikasi stok buku rendah.
- Grafik aktivitas bulanan menggunakan **Chart.js**.

### 📄 Laporan
- Laporan pinjam/kembali berdasarkan periode (harian, mingguan, bulanan).
- Laporan keterlambatan.
- Ekspor laporan ke **PDF / Excel**.

### 🛡️ Role & Permission (RBAC)
- Manajemen role menggunakan **Spatie Laravel Permission**.
- Pembagian hak akses sesuai peran.

---

## 👥 Peran Pengguna (Stakeholders)

| Role        | Deskripsi & Hak Akses |
|-------------|-------------------------|
| **Admin**   | Akses penuh: kelola data, kategori, anggota, role, dan lihat semua laporan. |
| **Petugas** | Kelola buku, anggota, dan transaksi pinjam/kembali (tanpa kelola role). |
| **Mahasiswa** | Registrasi, melihat buku tersedia, dan mengajukan peminjaman. |

---

## 🏗️ Arsitektur & Tech Stack

| Teknologi   | Keterangan |
|-------------|------------|
| **Framework** | Laravel 10.x |
| **Frontend**  | Blade + Bootstrap 5 |
| **Database**  | MySQL |
| **Auth**      | Laravel Breeze |
| **RBAC**      | Spatie Laravel Permission |
| **Mail Testing** | Mailtrap SMTP |
| **Charts**    | Chart.js |
| **Deployment (Opsional)** | Docker + Nginx |

---

## 🚀 Cara Menjalankan Project

```bash
# 1. Clone repository
git clone https://github.com/<username>/library-management-system.git
cd library-management-system

# 2. Install dependencies
composer install
npm install && npm run dev

# 3. Konfigurasi environment
cp .env.example .env
php artisan key:generate

# 4. Sesuaikan konfigurasi database & Mailtrap di file .env

# 5. Migrasi database & seeder
php artisan migrate --seed

# 6. Jalankan aplikasi
php artisan serve
