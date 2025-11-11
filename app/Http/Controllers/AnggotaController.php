<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
// use Illuminate\Validation\Rule;
// use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class AnggotaController extends Controller
{
    public function __construct()
    {
        // Hanya Admin dan Petugas yang bisa mengelola anggota
        $this->middleware('permission:manage-anggota');
    }

    /**
     * Menampilkan daftar semua anggota (Mahasiswa).
     */
    public function index()
    {
        // Hanya tampilkan user dengan role 'mahasiswa'
        $anggotas = User::role('mahasiswa')->latest()->get();
        return view('anggota.index', compact('anggotas'));
    }

    /**
     * Menampilkan form untuk menambah anggota manual (oleh Petugas/Admin).
     */
    public function create()
    {
        return view('anggota.create');
    }

    /**
     * Menyimpan anggota baru ke database.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'nim' => 'nullable|string|max:15|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'program_studi' => 'nullable|string|max:100',
        ]);

        $anggota = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'nim' => $request->nim,
            'program_studi' => $request->program_studi,
            'password' => Hash::make($request->password),
            'email_verified_at' => now(), // Verifikasi manual untuk yang ditambahkan admin
            'status_aktif' => true,
        ]);

        // Assign role 'mahasiswa' secara otomatis
        $anggota->assignRole('mahasiswa');

        return redirect()->route('anggota.index')->with('success', 'Anggota berhasil ditambahkan.');
    }

    /**
     * Mengubah status_aktif anggota (nonaktifkan/aktifkan).
     */
    public function toggleStatus(User $anggota)
    {
        // Pastikan user adalah anggota
        if (!$anggota->hasRole('mahasiswa')) {
            return back()->with('error', 'User ini bukan anggota mahasiswa.');
        }

        // Toggle status
        $anggota->update(['status_aktif' => !$anggota->status_aktif]);

        return back()->with('success', 'Status anggota berhasil diperbarui.');
    }

    // Metode edit dan update lainnya diimplementasikan sesuai kebutuhan
}