<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Storage;

class BukuController extends Controller
{
    // Middleware untuk granular permission control per method
    public function __construct()
    {
        // Read methods (index, show) - no middleware, accessible to all authenticated users
        // Create methods - require create-buku permission (applied at route level for efficiency)
        // Update methods - require update-buku permission (applied at route level for efficiency)
        // Delete methods - require delete-buku permission (applied at route level for efficiency)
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
            'deskripsi' => 'nullable|string', 
        ]);

        if ($request->hasFile('cover')) {
            // Store on `public` disk so files are saved to storage/app/public/covers
            $path = $request->file('cover')->store('covers', 'public');
            // Store DB path as 'storage/...' so asset('storage/...') works
            $validated['cover_buku'] = 'storage/' . ltrim($path, '/');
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
            'deskripsi' => 'nullable|string',
        ]);

        // ... logic update cover ...
        if ($request->hasFile('cover')) {
            // delete previous file from public disk if exists
            if ($buku->cover_buku) {
                $old = ltrim(preg_replace('#^storage/#', '', $buku->cover_buku), '/');
                if ($old && Storage::disk('public')->exists($old)) {
                    Storage::disk('public')->delete($old);
                }
            }

            // store new file on public disk
            $path = $request->file('cover')->store('covers', 'public');
            $validated['cover_buku'] = 'storage/' . ltrim($path, '/');
        } else {
            // ensure we don't overwrite cover_buku when no file uploaded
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

        // Hapus file cover jika ada (dari public disk)
        if ($buku->cover_buku) {
            $old = ltrim(preg_replace('#^storage/#', '', $buku->cover_buku), '/');
            if ($old && Storage::disk('public')->exists($old)) {
                Storage::disk('public')->delete($old);
            }
        }

        $buku->delete();
        return redirect()->route('buku.index')->with('success', 'Buku berhasil dihapus.');
    }
}