<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class TransaksiExport implements FromCollection, WithHeadings, WithStyles
{
    protected $laporans;

    public function __construct($laporans)
    {
        $this->laporans = $laporans;
    }

    public function collection()
    {
        return $this->laporans->map(function ($laporan, $index) {
            return [
                'No.' => $index + 1,
                'Anggota' => $laporan->user->name . ' (' . $laporan->user->nim . ')',
                'Buku' => $laporan->buku->judul,
                'ISBN' => $laporan->buku->isbn,
                'Tgl Pinjam' => $laporan->tanggal_pinjam?->format('d M Y'),
                'Tgl Kembali' => $laporan->tanggal_kembali?->format('d M Y') ?? '-',
                'Status' => ucfirst($laporan->status),
            ];
        });
    }

    public function headings(): array
    {
        return [
            'No.',
            'Anggota',
            'Buku',
            'ISBN',
            'Tgl Pinjam',
            'Tgl Kembali',
            'Status',
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => [
                'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
                'fill' => ['fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID, 'startColor' => ['rgb' => '4472C4']],
                'alignment' => ['horizontal' => 'center'],
            ],
        ];
    }
}
