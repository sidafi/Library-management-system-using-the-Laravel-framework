<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\User;
use App\Models\Buku;
use App\Models\Kategori;
use App\Models\Transaksi;
use Illuminate\Support\Facades\Hash;

// Test login as admin
$user = User::where('email', 'admin@perpustakaan.com')->first();
if (!$user) {
    echo "Admin user not found.\n";
    exit;
}

echo "Logged in as: " . $user->name . " (" . $user->email . ")\n";
echo "Roles: " . $user->roles->pluck('name')->join(', ') . "\n\n";

// Test CRUD Buku
echo "=== Testing Buku CRUD ===\n";

// Create Kategori first
$kategori = Kategori::firstOrCreate(['nama' => 'Test Kategori'], ['jumlah_buku' => 0]);
echo "Kategori created: " . $kategori->nama . "\n";

// Create Buku
$buku = Buku::create([
    'nama' => 'Test Buku',
    'stok' => 5,
    'kategori_id' => $kategori->id,
]);
echo "Buku created: " . $buku->nama . "\n";

// Read Buku
$foundBuku = Buku::find($buku->id);
echo "Buku found: " . $foundBuku->nama . "\n";

// Update Buku
$foundBuku->update(['stok' => 10]);
echo "Buku updated, new stok: " . $foundBuku->stok . "\n";

// Delete Buku
$foundBuku->delete();
echo "Buku deleted.\n\n";

// Test Transaksi
echo "=== Testing Transaksi ===\n";

// Create another Buku for transaction
$buku2 = Buku::create([
    'nama' => 'Buku Pinjam',
    'stok' => 3,
    'kategori_id' => $kategori->id,
]);
echo "Buku for transaction created: " . $buku2->nama . "\n";

// Create Transaksi
$transaksi = Transaksi::create([
    'user_id' => $user->id,
    'buku_id' => $buku2->id,
    'tanggal_pinjam' => now(),
    'status' => 'pending',
]);
echo "Transaksi created: " . $transaksi->status . "\n";

// Approve Transaksi
$transaksi->update(['status' => 'dipinjam']);
$buku2->decrement('stok');
echo "Transaksi approved, buku stok now: " . $buku2->stok . "\n";

// Return Buku
$transaksi->update(['status' => 'dikembalikan', 'tanggal_kembali' => now()]);
$buku2->increment('stok');
echo "Buku returned, stok now: " . $buku2->stok . "\n";

// Clean up
$transaksi->delete();
$buku2->delete();
$kategori->delete();

echo "\n=== CRUD Tests Completed Successfully ===\n";
