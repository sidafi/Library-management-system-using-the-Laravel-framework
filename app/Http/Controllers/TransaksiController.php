<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Transaksi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TransaksiController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Mahasiswa mengajukan permintaan peminjaman buku (Create Request).
     */
    public function requestPinjam(Request $request)
    {
        if (!auth()->user()->can('request-peminjaman')) {
            abort(403, 'Unauthorized action.');
        }

        $request->validate([
            'buku_id' => 'required|exists:bukus,id',
        ]);

        $buku = Buku::find($request->buku_id);
        $user = auth()->user();

        // Validasi: Stok harus tersedia
        if ($buku->stok < 1) {
            return back()->with('error', 'Stok buku tidak tersedia.');
        }
        
        // Validasi: 1 anggota tidak bisa meminjam buku yang sama dua kali secara bersamaan [cite: 71]
        $existing = Transaksi::where('user_id', $user->id)
            ->where('buku_id', $buku->id)
            ->where('status', 'dipinjam')
            ->exists();

        if ($existing) {
            return back()->with('error', 'Anda masih meminjam buku ini.');
        }

        // Buat permintaan peminjaman
        Transaksi::create([
            'user_id' => $user->id,
            'buku_id' => $buku->id,
            'tanggal_pinjam' => now(),
            'status' => 'pending', // Menunggu persetujuan petugas [cite: 69]
        ]);

        return back()->with('success', 'Permintaan peminjaman berhasil diajukan. Menunggu persetujuan petugas.');
    }

    /**
     * Petugas/Admin menyetujui permintaan peminjaman (Mengurangi Stok).
     */
    public function approve(Transaksi $transaksi)
    {
        if (!auth()->user()->can('manage-transaksi') || $transaksi->status != 'pending') {
            abort(403, 'Unauthorized action or invalid status.');
        }

        return DB::transaction(function () use ($transaksi) {
            $buku = $transaksi->buku;

            if ($buku->stok < 1) {
                return back()->with('error', 'Gagal menyetujui: Stok buku telah habis.');
            }

            // Kurangi stok buku otomatis [cite: 70]
            $buku->decrement('stok');

            // Update status transaksi
            $transaksi->update([
                'status' => 'dipinjam',
                'petugas_id' => auth()->user()->id, // Catat petugas yang menyetujui
            ]);

            return redirect()->route('transaksi.index')->with('success', 'Peminjaman berhasil disetujui. Stok dikurangi.');
        });
    }

    /**
     * Petugas/Admin mencatat pengembalian (Menambah Stok).
     */
    public function kembalikan(Transaksi $transaksi)
    {
        if (!auth()->user()->can('manage-transaksi') || $transaksi->status != 'dipinjam') {
            abort(403, 'Unauthorized action or invalid status.');
        }

        return DB::transaction(function () use ($transaksi) {
            $buku = $transaksi->buku;

            // Tambah stok buku otomatis [cite: 108]
            $buku->increment('stok');

            // Update status transaksi
            $transaksi->update([
                'status' => 'dikembalikan',
                'tanggal_kembali' => now(),
            ]);

            return redirect()->route('transaksi.index')->with('success', 'Pengembalian berhasil dicatat. Stok buku diperbarui.');
        });
    }

    // Metode index(), show(), edit(), destroy() lainnya diimplementasikan sesuai kebutuhan CRUD oleh Petugas/Admin
    public function index()
    {
        if (!auth()->user()->can('manage-transaksi')) {
            abort(403, 'Unauthorized action.');
        }
        $transaksis = Transaksi::with(['user', 'buku'])->latest()->get();
        return view('transaksi.index', compact('transaksis'));
    }
}