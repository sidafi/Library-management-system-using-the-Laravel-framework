<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class KategoriController extends Controller
{
    // Middleware untuk memastikan hanya Admin dan Petugas yang bisa mengakses CRUD
    public function __construct()
    {
        $this->middleware('auth');
        // Gunakan @can atau pengecekan manual di tiap method untuk kontrol lebih granular
    }

    /**
     * Menampilkan daftar semua kategori buku.
     */
    public function index()
    {
        if (!auth()->user()->can('read-kategori')) {
            abort(403, 'Unauthorized action.');
        }

    $kategoris = Kategori::withCount('bukus')->withSum('bukus', 'stok')->get();
        return view('kategori.index', compact('kategoris'));
    }

    /**
     * Menampilkan detail kategori (read-only).
     */
    public function show(Kategori $kategori)
    {
        if (!auth()->user()->can('read-kategori')) {
            abort(403, 'Unauthorized action.');
        }

        // Eager load buku relation for the show view
        $kategori->load('bukus');
        return view('kategori.show', compact('kategori'));
    }

    /**
     * Menampilkan form untuk membuat kategori baru.
     */
    public function create()
    {
        if (!auth()->user()->can('create-kategori')) {
            abort(403, 'Unauthorized action.');
        }
        return view('kategori.create');
    }

    /**
     * Menyimpan kategori baru ke database.
     */
    public function store(Request $request)
    {
        if (!auth()->user()->can('create-kategori')) {
            abort(403, 'Unauthorized action.');
        }

        $validated = $request->validate([
            'nama' => 'required|string|max:100|unique:kategoris',
            // jumlah_buku is computed from buku stok; not required on create
        ]);

        Kategori::create(['nama' => $validated['nama']]);
        return redirect()->route('kategori.index')->with('success', 'Kategori berhasil ditambahkan.');
    }

    /**
     * Menampilkan form untuk mengedit kategori.
     */
    public function edit(Kategori $kategori)
    {
        if (!auth()->user()->can('update-kategori')) {
            abort(403, 'Unauthorized action.');
        }
        return view('kategori.edit', compact('kategori'));
    }

    /**
     * Memperbarui data kategori di database.
     */
    public function update(Request $request, Kategori $kategori)
    {
        if (!auth()->user()->can('update-kategori')) {
            abort(403, 'Unauthorized action.');
        }

        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:100', Rule::unique('kategoris')->ignore($kategori->id)],
            // jumlah_buku is computed dynamically; do not accept manual input
        ]);

        $kategori->update(['nama' => $validated['nama']]);
        return redirect()->route('kategori.index')->with('success', 'Kategori berhasil diperbarui.');
    }

    /**
     * Menghapus kategori dari database.
     */
    public function destroy(Kategori $kategori)
    {
        if (!auth()->user()->can('delete-kategori')) {
            abort(403, 'Unauthorized action.');
        }

        // Cek relasi sebelum hapus (agar tidak terjadi error integritas)
        if ($kategori->bukus()->exists()) {
            return redirect()->route('kategori.index')->with('error', 'Kategori tidak dapat dihapus karena masih digunakan oleh buku.');
        }

        $kategori->delete();
        return redirect()->route('kategori.index')->with('success', 'Kategori berhasil dihapus.');
    }
}
