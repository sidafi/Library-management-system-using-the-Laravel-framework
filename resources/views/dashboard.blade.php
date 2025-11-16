<x-app-layout>
    <x-slot name="header">
        <h2 class="text-2xl font-bold text-gray-900">Dashboard</h2>
    </x-slot>

    <div class="space-y-8">
        <!-- Welcome Section -->
        <div class="card-elevated p-8 animate-fade-in-up">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl md:text-4xl font-bold text-gradient mb-2">
                        Selamat Datang, {{ Auth::user()->name }}! 👋
                    </h1>
                    <p class="text-slate-600 text-lg">
                        Selamat datang kembali ke Sistem Informasi Perpustakaan
                    </p>
                    <div class="mt-4 flex flex-wrap gap-2">
                        @foreach(Auth::user()->roles as $role)
                            <span class="badge badge-primary capitalize">{{ $role->name }}</span>
                        @endforeach
                    </div>
                </div>
                <div class="hidden lg:block">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-24 w-24 text-primary-200 opacity-50" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M12 6.253v13m0-13C6.5 6.253 2 10.998 2 17s4.5 10.747 10 10.747c5.5 0 10-4.998 10-10.747C22 11.001 17.5 6.253 12 6.253z" />
                    </svg>
                </div>
            </div>
        </div>

        <!-- Statistics Section (Admin/Petugas) -->
        @hasanyrole('admin|petugas')
        <div>
            <h2 class="section-header">Ringkasan Sistem</h2>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <!-- Total Buku -->
                <div class="stat-card bg-gradient-to-br from-blue-600 to-blue-800 hover:shadow-lg transition-all duration-300 animate-fade-in-up" style="animation-delay: 0.1s">
                    <div class="relative z-10">
                        <div class="flex items-center justify-between mb-2">
                            <p class="text-sm font-medium text-blue-100">Total Judul Buku</p>
                        </div>
                        <h3 class="text-4xl font-bold">{{ $total_buku ?? 0 }}</h3>
                        <p class="text-sm text-blue-100 mt-3">Koleksi terdaftar</p>
                    </div>
                </div>

                <!-- Total Anggota -->
                <div class="stat-card bg-gradient-to-br from-emerald-600 to-emerald-800 hover:shadow-lg transition-all duration-300 animate-fade-in-up" style="animation-delay: 0.2s">
                    <div class="relative z-10">
                        <div class="flex items-center justify-between mb-2">
                            <p class="text-sm font-medium text-emerald-100">Anggota Aktif</p>
                        </div>
                        <h3 class="text-4xl font-bold">{{ $total_anggota ?? 0 }}</h3>
                        <p class="text-sm text-emerald-100 mt-3">Pengguna terdaftar</p>
                    </div>
                </div>

                <!-- Buku Dipinjam -->
                <div class="stat-card bg-gradient-to-br from-amber-600 to-amber-800 hover:shadow-lg transition-all duration-300 animate-fade-in-up" style="animation-delay: 0.3s">
                    <div class="relative z-10">
                        <div class="flex items-center justify-between mb-2">
                            <p class="text-sm font-medium text-amber-100">Buku Dipinjam</p>
                        </div>
                        <h3 class="text-4xl font-bold">{{ $transaksi_dipinjam ?? 0 }}</h3>
                        <p class="text-sm text-amber-100 mt-3">Sedang beredar</p>
                    </div>
                </div>

                <!-- Permintaan Pending -->
                <div class="stat-card bg-gradient-to-br from-rose-600 to-rose-800 hover:shadow-lg transition-all duration-300 animate-fade-in-up" style="animation-delay: 0.4s">
                    <div class="relative z-10">
                        <div class="flex items-center justify-between mb-2">
                            <p class="text-sm font-medium text-rose-100">Permintaan Pending</p>
                        </div>
                        <h3 class="text-4xl font-bold">{{ $permintaan_pending ?? 0 }}</h3>
                        <p class="text-sm text-rose-100 mt-3">Menunggu persetujuan</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Chart Section -->
        <div class="card-elevated p-8">
            <h2 class="section-header mb-6">Aktivitas Peminjaman Bulanan</h2>
            <div class="relative" style="height: 400px;">
                <canvas id="monthlyActivityChart"></canvas>
            </div>
        </div>

        @push('scripts')
        <!-- Chart.js CDN -->
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

        <script>
            (function () {
                const labels = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];

                function randomData() {
                    return labels.map(() => Math.floor(Math.random() * 40) + 10);
                }

                const borrowData = randomData();
                const returnData = randomData();

                const ctx = document.getElementById('monthlyActivityChart').getContext('2d');
                const monthlyChart = new Chart(ctx, {
                    type: 'line',
                    data: {
                        labels: labels,
                        datasets: [
                            {
                                label: 'Peminjaman',
                                data: borrowData,
                                borderColor: 'rgb(6, 132, 199)',
                                backgroundColor: 'rgba(6, 132, 199, 0.1)',
                                tension: 0.4,
                                fill: true,
                                pointRadius: 5,
                                pointBackgroundColor: 'rgb(6, 132, 199)',
                                pointBorderColor: '#fff',
                                pointBorderWidth: 2,
                                pointHoverRadius: 7,
                            },
                            {
                                label: 'Pengembalian',
                                data: returnData,
                                borderColor: 'rgb(34, 197, 94)',
                                backgroundColor: 'rgba(34, 197, 94, 0.1)',
                                tension: 0.4,
                                fill: true,
                                pointRadius: 5,
                                pointBackgroundColor: 'rgb(34, 197, 94)',
                                pointBorderColor: '#fff',
                                pointBorderWidth: 2,
                                pointHoverRadius: 7,
                            }
                        ]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                position: 'top',
                                labels: {
                                    usePointStyle: true,
                                    padding: 20,
                                    font: { size: 14, weight: '600' },
                                }
                            },
                        },
                        scales: {
                            y: {
                                beginAtZero: true,
                                ticks: { stepSize: 10 },
                                grid: { color: 'rgba(0,0,0,0.05)' }
                            },
                            x: {
                                grid: { display: false }
                            }
                        }
                    }
                });

                function simulateUpdate() {
                    borrowData.forEach((_, i) => borrowData[i] = Math.max(0, borrowData[i] + (Math.floor(Math.random() * 11) - 5)));
                    returnData.forEach((_, i) => returnData[i] = Math.max(0, returnData[i] + (Math.floor(Math.random() * 11) - 5)));
                    monthlyChart.update('active');
                }

                setInterval(simulateUpdate, 5000);
            })();
        </script>
        @endpush

        @endhasanyrole

        <!-- Student Section -->
        @role('mahasiswa')
        <div>
            <h2 class="section-header">Riwayat Peminjaman Terbaru</h2>

            @if(isset($riwayat_pinjam) && $riwayat_pinjam->count() > 0)
                <div class="card overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead class="bg-slate-50 border-b border-slate-200">
                                <tr>
                                    <th class="px-6 py-4 text-left text-sm font-semibold text-slate-900">Judul Buku</th>
                                    <th class="px-6 py-4 text-left text-sm font-semibold text-slate-900">Tanggal Pinjam</th>
                                    <th class="px-6 py-4 text-left text-sm font-semibold text-slate-900">Status</th>
                                    <th class="px-6 py-4 text-left text-sm font-semibold text-slate-900">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-200">
                                @foreach($riwayat_pinjam as $transaksi)
                                <tr class="hover:bg-slate-50 transition-colors">
                                    <td class="px-6 py-4 text-sm text-slate-900">{{ $transaksi->buku->judul }}</td>
                                    <td class="px-6 py-4 text-sm text-slate-600">{{ $transaksi->tanggal_pinjam->format('d M Y') }}</td>
                                    <td class="px-6 py-4 text-sm">
                                        @if($transaksi->status == 'dipinjam')
                                            <span class="badge badge-warning">Dipinjam</span>
                                        @elseif($transaksi->status == 'pending')
                                            <span class="badge badge-primary">Pending</span>
                                        @else
                                            <span class="badge badge-success">Dikembalikan</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 text-sm">
                                        <a href="{{ route('buku.show', $transaksi->buku) }}" class="text-primary-600 hover:text-primary-800 font-medium transition-colors">
                                            Lihat →
                                        </a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @else
                <div class="card p-12 text-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-16 w-16 text-slate-300 mx-auto mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6.253v13m0-13C6.5 6.253 2 10.998 2 17s4.5 10.747 10 10.747c5.5 0 10-4.998 10-10.747C22 11.001 17.5 6.253 12 6.253z" />
                    </svg>
                    <p class="text-slate-600 mb-4 text-lg">Belum ada riwayat peminjaman</p>
                    <a href="{{ route('buku.index') }}" class="btn-primary inline-block">
                        🔍 Cari Buku Sekarang
                    </a>
                </div>
            @endif
        </div>
        @endrole
    </div>
</x-app-layout>
