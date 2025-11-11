<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use Illuminate\Http\Request;
// Asumsi menggunakan package seperti Spatie Media Library atau laravel-excel
// use Barryvdh\DomPDF\Facade\Pdf; 
// use Maatwebsite\Excel\Facades\Excel; 

class LaporanController extends Controller
{
    public function __construct()
    {
        // Hanya Admin dan Petugas yang bisa melihat laporan
        $this->middleware('permission:read-laporan');
    }

    /**
     * Menampilkan halaman filter dan hasil laporan.
     */
    public function index(Request $request)
    {
        $query = Transaksi::with(['user', 'buku']);

        // Filter berdasarkan periode (jika ada input)
        if ($request->filled('start_date') && $request->filled('end_date')) {
            $query->whereDate('tanggal_pinjam', '>=', $request->start_date)
                  ->whereDate('tanggal_pinjam', '<=', $request->end_date);
        }

        $laporans = $query->latest('tanggal_pinjam')->get();

        return view('laporan.index', compact('laporans'));
    }

    /**
     * Ekspor laporan ke format PDF.
     */
    public function exportPdf(Request $request)
    {
        // Logika query sama seperti index()
        $laporans = Transaksi::with(['user', 'buku'])
                        ->whereDate('tanggal_pinjam', '>=', $request->start_date)
                        ->whereDate('tanggal_pinjam', '<=', $request->end_date)
                        ->get();
        
        // --- Implementasi PDF (Asumsi menggunakan DomPDF) ---
        // $pdf = PDF::loadView('laporan.pdf_template', compact('laporans'));
        // return $pdf->download('laporan_peminjaman_' . now()->format('Ymd') . '.pdf');
        
        return back()->with('success', 'Fungsi ekspor PDF berhasil dieksekusi (memerlukan package PDF).');
    }

    /**
     * Ekspor laporan ke format Excel.
     */
    public function exportExcel(Request $request)
    {
        // Logika query sama seperti index()
        $laporans = Transaksi::with(['user', 'buku'])
                        ->whereDate('tanggal_pinjam', '>=', $request->start_date)
                        ->whereDate('tanggal_pinjam', '<=', $request->end_date)
                        ->get();

        // --- Implementasi Excel (Asumsi menggunakan Maatwebsite) ---
        // return Excel::download(new TransaksiExport($laporans), 'laporan_peminjaman.xlsx');

        return back()->with('success', 'Fungsi ekspor Excel berhasil dieksekusi (memerlukan package Excel).');
    }
}