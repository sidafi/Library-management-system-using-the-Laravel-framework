<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Storage;

class BukuController extends Controller
{
    // Middleware untuk semua kecuali index dan show (yang bisa diakses Mahasiswa)
    public function __construct()
    {
        // Perlindungan ini diterapkan hanya pada method CRUD (create, store, edit, update, destroy)
        $this->middleware('permission:create-buku')->except(['index', 'show']);
    }

    /**
     * Menampilkan daftar semua buku (Akses R: Admin, Petugas, Mahasiswa).
     */
    public function index()
    {
        $bukus = Buku::with('kategori')->get();
        return view('buku.index', compact('bukus'));
    }

    /**
     * Menampilkan form untuk membuat buku baru.
     */
    public function create()
    {
        // Pengecekan otorisasi tambahan (redundant, tapi baik untuk UI)
        if (!auth()->user()->can('create-buku')) {
            abort(403, 'Unauthorized action.');
        }
        $kategoris = Kategori::all();
        return view('buku.create', compact('kategoris'));
    }

    /**
     * Menyimpan buku baru ke database.
     */
    public function store(Request $request)
    {
        if (!auth()->user()->can('create-buku')) {
            abort(403, 'Unauthorized action.');
        }

        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'isbn' => 'required|string|max:20|unique:bukus,isbn', // ISBN unik
            'penulis' => 'required|string|max:150',
            'stok' => 'required|integer|min:0', // Stok minimal 0
            'kategori_id' => 'required|exists:kategoris,id',
            'cover' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048', 
        ]);

        if ($request->hasFile('cover')) {
            $path = $request->file('cover')->store('public/covers');
            $validated['cover_buku'] = str_replace('public/', 'storage/', $path);
        }

        Buku::create($validated);
        return redirect()->route('buku.index')->with('success', 'Buku berhasil ditambahkan.');
    }

    /**
     * Menampilkan detail buku (Akses R: Admin, Petugas, Mahasiswa).
     */
    public function show(Buku $buku)
    {
        return view('buku.show', compact('buku'));
    }

    /**
     * Menampilkan form untuk mengedit buku.
     */
    public function edit(Buku $buku)
    {
        if (!auth()->user()->can('update-buku')) {
            abort(403, 'Unauthorized action.');
        }
        $kategoris = Kategori::all();
        return view('buku.edit', compact('buku', 'kategoris'));
    }

    /**
     * Mengupdate buku di database.
     */
    public function update(Request $request, Buku $buku)
    {
        if (!auth()->user()->can('update-buku')) {
            abort(403, 'Unauthorized action.');
        }

        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'isbn' => ['required', 'string', 'max:20', Rule::unique('bukus')->ignore($buku->id)],
            'penulis' => 'required|string|max:150',
            'stok' => 'required|integer|min:0',
            'kategori_id' => 'required|exists:kategoris,id',
            'cover' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        // ... logic update cover ...
        if ($request->hasFile('cover')) {
            if ($buku->cover_buku && Storage::exists(str_replace('storage/', 'public/', $buku->cover_buku))) {
                Storage::delete(str_replace('storage/', 'public/', $buku->cover_buku));
            }
            $path = $request->file('cover')->store('public/covers');
            $validated['cover_buku'] = str_replace('public/', 'storage/', $path);
        } else {
            // Hapus field cover_buku dari validated agar tidak menimpa dengan null jika tidak ada file baru
             unset($validated['cover']); 
        }


        $buku->update($validated);
        return redirect()->route('buku.index')->with('success', 'Buku berhasil diupdate.');
    }

    /**
     * Menghapus buku dari database.
     */
    public function destroy(Buku $buku)
    {
        if (!auth()->user()->can('delete-buku')) {
            abort(403, 'Unauthorized action.');
        }

        // Hapus file cover jika ada
        if ($buku->cover_buku && Storage::exists(str_replace('storage/', 'public/', $buku->cover_buku))) {
            Storage::delete(str_replace('storage/', 'public/', $buku->cover_buku));
        }

        $buku->delete();
        return redirect()->route('buku.index')->with('success', 'Buku berhasil dihapus.');
    }
}