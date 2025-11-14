<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
// use Illuminate\Validation\Rule;
// use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class AnggotaController extends Controller
{
    public function __construct()
    {
        // Petugas hanya bisa read, Admin bisa manage
        $this->middleware('permission:read-anggota')->only(['index', 'show']);
        // Admin dan Petugas: manage anggota lain (CRUD full)
        $this->middleware('permission:manage-anggota')->except(['index', 'show', 'myProfile', 'editMyProfile', 'updateMyProfile']);
        // Mahasiswa: manage profil sendiri saja
        $this->middleware('permission:manage-own-profile')->only(['myProfile', 'editMyProfile', 'updateMyProfile']);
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
     *
     * @param Request $request
     * @return \Illuminate\Http\RedirectResponse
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
     *
     * @param User $anggota
     * @return \Illuminate\Http\RedirectResponse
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

    /**
     * Menampilkan profil mahasiswa sendiri (untuk role mahasiswa).
     *
     * @return \Illuminate\View\View
     */
    public function myProfile()
    {
        /** @var User $anggota */
        $anggota = auth()->user(); // @phpstan-ignore-line
        return view('anggota.myProfile', compact('anggota'));
    }

    /**
     * Menampilkan form edit profil mahasiswa sendiri.
     *
     * @return \Illuminate\View\View
     */
    public function editMyProfile()
    {
        /** @var User $anggota */
        $anggota = auth()->user(); // @phpstan-ignore-line
        return view('anggota.editMyProfile', compact('anggota'));
    }

    /**
     * Memperbarui profil mahasiswa sendiri.
     *
     * @param Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function updateMyProfile(Request $request)
    {
        /** @var User $anggota */
        $anggota = auth()->user(); // @phpstan-ignore-line

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $anggota->id,
            'nim' => 'nullable|string|max:15|unique:users,nim,' . $anggota->id,
            'program_studi' => 'nullable|string|max:100',
            'kontak' => 'nullable|string|max:255',
        ]);

        $anggota->update($request->only(['name', 'email', 'nim', 'program_studi', 'kontak']));

        return redirect()->route('anggota.myProfile')->with('success', 'Profil berhasil diperbarui.');
    }

    // Metode edit dan update lainnya diimplementasikan sesuai kebutuhan
}