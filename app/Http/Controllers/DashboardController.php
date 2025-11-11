<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Transaksi;
use App\Models\User;
// use Illuminate\Http\Request;
// use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class DashboardController extends Controller
{
    /**
     * Menampilkan dashboard sesuai peran pengguna.
     */
    public function index()
    {
        $user = auth()->user();

        $data = [];

        // 2. Data untuk Admin dan Petugas (Statistik)
        if ($user->hasAnyRole(['admin', 'petugas'])) {
            $data['total_buku'] = Buku::count();
            $data['total_anggota'] = User::role('mahasiswa')->where('status_aktif', true)->count();
            $data['transaksi_dipinjam'] = Transaksi::where('status', 'dipinjam')->count();
            $data['permintaan_pending'] = Transaksi::where('status', 'pending')->count();
            
            // Logika sederhana untuk Chart.js (dummy data)
            $data['chart_labels'] = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun'];
            $data['chart_data'] = [rand(10, 50), rand(10, 50), rand(10, 50), rand(10, 50), rand(10, 50), rand(10, 50)];
        }

        // 3. Data Khusus untuk Mahasiswa
        if ($user->hasRole('mahasiswa')) {
            $data['riwayat_pinjam'] = Transaksi::where('user_id', $user->id)
                                    ->with('buku')
                                    ->latest()
                                    ->take(5) // Ambil 5 riwayat terbaru
                                    ->get();
        }

        return view('dashboard', $data);
    }
}