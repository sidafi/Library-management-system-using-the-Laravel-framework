<!DOCTYPE html>
<html>
<head>
    <title>Laporan Peminjaman Perpustakaan</title>
    <style>
        body { font-family: sans-serif; }
        h1 { text-align: center; color: #333; margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; font-size: 10px; }
        th { background-color: #f2f2f2; }
    </style>
</head>
<body>
    <h1>Laporan Peminjaman Perpustakaan</h1>

    <p>Periode: {{ request('start_date') }} s/d {{ request('end_date') }}</p>

    <table>
        <thead>
            <tr>
                <th>No.</th>
                <th>Anggota</th>
                <th>Buku</th>
                <th>ISBN</th>
                <th>Tgl Pinjam</th>
                <th>Tgl Kembali</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($laporans as $index => $laporan)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $laporan->user->name }} ({{ $laporan->user->nim }})</td>
                <td>{{ $laporan->buku->judul }}</td>
                <td>{{ $laporan->buku->isbn }}</td>
                <td>{{ $laporan->tanggal_pinjam?->format('d M Y') }}</td>
                <td>{{ $laporan->tanggal_kembali?->format('d M Y') ?? '-' }}</td>
                <td>{{ ucfirst($laporan->status) }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>