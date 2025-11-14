<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use App\Models\Buku;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;

class PeminjamanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Admin & Petugas: Lihat semua peminjaman
        // Mahasiswa: Lihat peminjaman sendiri
        if (Auth::user()->hasRole('mahasiswa')) {
            $peminjamans = Peminjaman::where('user_id', Auth::id())
                ->with(['user', 'buku.kategori'])
                ->latest()
                ->paginate(10);
        } else {
            $peminjamans = Peminjaman::with(['user', 'buku.kategori'])
                ->latest()
                ->paginate(10);
        }

        return view('peminjaman.index', compact('peminjamans'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // Mahasiswa hanya bisa request peminjaman
        if (Auth::user()->hasRole('mahasiswa')) {
            $bukus = Buku::where('stok', '>', 0)->with('kategori')->get();
            return view('peminjaman.create', compact('bukus'));
        }

        // Admin & Petugas bisa buat peminjaman untuk user lain
        $bukus = Buku::where('stok', '>', 0)->with('kategori')->get();
        $users = User::whereHas('roles', function($q) {
            $q->where('name', 'mahasiswa');
        })->get();

        return view('peminjaman.create', compact('bukus', 'users'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'buku_id' => 'required|exists:bukus,id',
            'tanggal_pinjam' => 'required|date|after_or_equal:today',
            'tanggal_kembali' => 'nullable|date|after:tanggal_pinjam',
            'catatan' => 'nullable|string|max:500',
        ]);

        // Mahasiswa request peminjaman untuk diri sendiri
        if (Auth::user()->hasRole('mahasiswa')) {
            $userId = Auth::id();
        } else {
            // Admin/Petugas bisa assign ke user lain
            $request->validate([
                'user_id' => 'required|exists:users,id',
            ]);
            $userId = $request->user_id;
        }

        // Cek stok buku
        $buku = Buku::findOrFail($request->buku_id);
        if ($buku->stok <= 0) {
            return back()->withErrors(['buku_id' => 'Buku tidak tersedia (stok habis)']);
        }

        // Cek apakah user sudah meminjam buku yang sama dan belum dikembalikan
        $existingPeminjaman = Peminjaman::where('user_id', $userId)
            ->where('buku_id', $request->buku_id)
            ->where('status', 'dipinjam')
            ->first();

        if ($existingPeminjaman) {
            return back()->withErrors(['buku_id' => 'Anda sudah meminjam buku ini dan belum mengembalikannya']);
        }

        // Jika mahasiswa, buat transaksi dengan status 'pending'
        if (Auth::user()->hasRole('mahasiswa')) {
            \App\Models\Transaksi::create([
                'user_id' => $userId,
                'buku_id' => $request->buku_id,
                'tanggal_pinjam' => $request->tanggal_pinjam,
                'tanggal_kembali' => $request->tanggal_kembali,
                'status' => 'pending',
            ]);

            return redirect()->route('dashboard')
                ->with('success', 'Permintaan peminjaman berhasil diajukan. Tunggu persetujuan petugas.');
        } else {
            // Admin/Petugas langsung buat peminjaman
            Peminjaman::create([
                'user_id' => $userId,
                'buku_id' => $request->buku_id,
                'tanggal_pinjam' => $request->tanggal_pinjam,
                'tanggal_kembali' => $request->tanggal_kembali,
                'status' => 'dipinjam',
                'catatan' => $request->catatan,
            ]);

            // Kurangi stok buku
            $buku->decrement('stok');

            return redirect()->route('admin.peminjaman.index')
                ->with('success', 'Peminjaman berhasil dibuat');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $peminjaman = Peminjaman::with(['user', 'buku.kategori', 'pengembalian'])->findOrFail($id);

        // Mahasiswa hanya bisa lihat peminjaman sendiri
        if (Auth::user()->hasRole('mahasiswa') && $peminjaman->user_id !== Auth::id()) {
            abort(403);
        }

        return view('peminjaman.show', compact('peminjaman'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $peminjaman = Peminjaman::findOrFail($id);

        // Mahasiswa tidak bisa edit peminjaman
        if (Auth::user()->hasRole('mahasiswa')) {
            abort(403);
        }

        $bukus = Buku::with('kategori')->get();
        $users = User::whereHas('roles', function($q) {
            $q->where('name', 'mahasiswa');
        })->get();

        return view('peminjaman.edit', compact('peminjaman', 'bukus', 'users'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $peminjaman = Peminjaman::findOrFail($id);

        // Mahasiswa tidak bisa update peminjaman
        if (Auth::user()->hasRole('mahasiswa')) {
            abort(403);
        }

        $request->validate([
            'buku_id' => 'required|exists:bukus,id',
            'user_id' => 'required|exists:users,id',
            'tanggal_pinjam' => 'required|date',
            'tanggal_kembali' => 'nullable|date|after:tanggal_pinjam',
            'status' => 'required|in:dipinjam,dikembalikan,terlambat',
            'catatan' => 'nullable|string|max:500',
        ]);

        $peminjaman->update($request->all());

        return redirect()->route('admin.peminjaman.index')
            ->with('success', 'Peminjaman berhasil diperbarui');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $peminjaman = Peminjaman::findOrFail($id);

        // Mahasiswa tidak bisa hapus peminjaman
        if (Auth::user()->hasRole('mahasiswa')) {
            abort(403);
        }

        // Jika status masih dipinjam, kembalikan stok buku
        if ($peminjaman->status === 'dipinjam') {
            $peminjaman->buku->increment('stok');
        }

        $peminjaman->delete();

        return redirect()->route('admin.peminjaman.index')
            ->with('success', 'Peminjaman berhasil dihapus');
    }
}
