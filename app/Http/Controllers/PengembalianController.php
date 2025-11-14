<?php

namespace App\Http\Controllers;

use App\Models\Pengembalian;
use App\Models\Peminjaman;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class PengembalianController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $pengembalians = Pengembalian::with(['peminjaman.user', 'peminjaman.buku.kategori'])
            ->latest()
            ->paginate(10);

        return view('pengembalian.index', compact('pengembalians'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // Ambil peminjaman yang belum dikembalikan
        $peminjamans = Peminjaman::where('status', 'dipinjam')
            ->with(['user', 'buku.kategori'])
            ->get();

        return view('pengembalian.create', compact('peminjamans'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'peminjaman_id' => 'required|exists:peminjamans,id',
            'tanggal_pengembalian' => 'required|date|after_or_equal:today',
            'denda' => 'nullable|integer|min:0',
            'catatan' => 'nullable|string|max:500',
        ]);

        $peminjaman = Peminjaman::findOrFail($request->peminjaman_id);

        // Pastikan peminjaman belum dikembalikan
        if ($peminjaman->status !== 'dipinjam') {
            return back()->withErrors(['peminjaman_id' => 'Peminjaman ini sudah dikembalikan']);
        }

        // Hitung denda jika terlambat
        $tanggalKembali = Carbon::parse($peminjaman->tanggal_kembali);
        $tanggalPengembalian = Carbon::parse($request->tanggal_pengembalian);
        $denda = $request->denda ?? 0;

        if ($tanggalPengembalian->gt($tanggalKembali)) {
            // Jika terlambat, hitung denda otomatis (misal Rp 1000 per hari)
            $hariTerlambat = $tanggalKembali->diffInDays($tanggalPengembalian);
            $dendaOtomatis = $hariTerlambat * 1000;
            $denda = max($denda, $dendaOtomatis);
        }

        // Buat pengembalian
        Pengembalian::create([
            'peminjaman_id' => $request->peminjaman_id,
            'tanggal_pengembalian' => $request->tanggal_pengembalian,
            'denda' => $denda,
            'status' => $tanggalPengembalian->gt($tanggalKembali) ? 'terlambat' : 'dikembalikan',
            'catatan' => $request->catatan,
        ]);

        // Update status peminjaman
        $peminjaman->update([
            'status' => $tanggalPengembalian->gt($tanggalKembali) ? 'terlambat' : 'dikembalikan',
            'tanggal_kembali' => $request->tanggal_pengembalian,
        ]);

        // Kembalikan stok buku
        $peminjaman->buku->increment('stok');

        return redirect()->route('admin.pengembalian.index')
            ->with('success', 'Pengembalian berhasil diproses');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $pengembalian = Pengembalian::with(['peminjaman.user', 'peminjaman.buku.kategori'])->findOrFail($id);

        return view('pengembalian.show', compact('pengembalian'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $pengembalian = Pengembalian::with('peminjaman')->findOrFail($id);

        return view('pengembalian.edit', compact('pengembalian'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $pengembalian = Pengembalian::findOrFail($id);

        $request->validate([
            'tanggal_pengembalian' => 'required|date',
            'denda' => 'required|integer|min:0',
            'status' => 'required|in:dikembalikan,terlambat',
            'catatan' => 'nullable|string|max:500',
        ]);

        $pengembalian->update($request->all());

        return redirect()->route('admin.pengembalian.index')
            ->with('success', 'Pengembalian berhasil diperbarui');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $pengembalian = Pengembalian::findOrFail($id);

        // Jika menghapus pengembalian, kembalikan status peminjaman ke dipinjam
        $peminjaman = $pengembalian->peminjaman;
        $peminjaman->update(['status' => 'dipinjam']);

        // Kurangi stok buku kembali (karena buku "belum dikembalikan")
        $peminjaman->buku->decrement('stok');

        $pengembalian->delete();

        return redirect()->route('admin.pengembalian.index')
            ->with('success', 'Pengembalian berhasil dihapus');
    }
}
