<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">

                    <h1 class="text-3xl font-bold mb-4">
                        Selamat Datang, {{ Auth::user()->name }}!
                    </h1>
                    <p class="mb-6 text-lg">
                        Peran Anda: 
                        @foreach(Auth::user()->roles as $role)
                            <span class="bg-blue-100 text-blue-800 text-sm font-medium me-2 px-2.5 py-0.5 rounded">{{ ucfirst($role->name) }}</span>
                        @endforeach
                    </p>

                    {{-- WIDGET STATISTIK KHUSUS ADMIN / PETUGAS --}}
                    @hasanyrole('admin|petugas')
                    <h3 class="text-xl font-semibold mb-4 border-b pb-2 text-gray-700">Ringkasan Sistem</h3>
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
                        
                        {{-- Total Buku --}}
                        <div class="bg-indigo-500 text-white p-5 rounded-lg shadow-lg">
                            <p class="text-sm opacity-80">Total Judul Buku</p>
                            <h4 class="text-4xl font-extrabold mt-1">{{ $total_buku ?? 0 }}</h4>
                        </div>

                        {{-- Anggota Aktif --}}
                        <div class="bg-teal-500 text-white p-5 rounded-lg shadow-lg">
                            <p class="text-sm opacity-80">Anggota Aktif</p>
                            <h4 class="text-4xl font-extrabold mt-1">{{ $total_anggota ?? 0 }}</h4>
                        </div>
                        
                        {{-- Transaksi Dipinjam --}}
                        <div class="bg-yellow-600 text-white p-5 rounded-lg shadow-lg">
                            <p class="text-sm opacity-80">Buku Dipinjam</p>
                            <h4 class="text-4xl font-extrabold mt-1">{{ $transaksi_dipinjam ?? 0 }}</h4>
                        </div>

                        {{-- Permintaan Pending --}}
                        <div class="bg-red-600 text-white p-5 rounded-lg shadow-lg">
                            <p class="text-sm opacity-80">Permintaan Pending</p>
                            <h4 class="text-4xl font-extrabold mt-1">{{ $permintaan_pending ?? 0 }}</h4>
                        </div>
                    </div>

                    <h3 class="text-xl font-semibold mb-4 border-b pb-2 text-gray-700">Aktivitas Peminjaman Bulanan (Dummy Chart)</h3>
                    {{-- Chart.js: Grafik Peminjaman vs Pengembalian (dummy, update berkala untuk simulasi real-time) --}}
                    <div class="p-4 bg-gray-50 rounded-lg border">
                        <canvas id="monthlyActivityChart" width="400" height="180"></canvas>
                    </div>

                    @push('scripts')
                    <!-- Chart.js CDN -->
                    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

                    <script>
                        (function () {
                            // Labels bulan (Jan - Dec)
                            const labels = [
                                'Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun',
                                'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'
                            ];

                            // Generate dummy initial data (0-50)
                            function randomData() {
                                return labels.map(() => Math.floor(Math.random() * 40) + 5);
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
                                            borderColor: 'rgba(59,130,246,0.9)',
                                            backgroundColor: 'rgba(59,130,246,0.2)',
                                            tension: 0.3,
                                            fill: true,
                                            pointRadius: 3,
                                        },
                                        {
                                            label: 'Pengembalian',
                                            data: returnData,
                                            borderColor: 'rgba(16,185,129,0.9)',
                                            backgroundColor: 'rgba(16,185,129,0.15)',
                                            tension: 0.3,
                                            fill: true,
                                            pointRadius: 3,
                                        }
                                    ]
                                },
                                options: {
                                    responsive: true,
                                    maintainAspectRatio: false,
                                    plugins: {
                                        legend: { position: 'top' },
                                    },
                                    scales: {
                                        y: {
                                            beginAtZero: true,
                                            ticks: { stepSize: 10 }
                                        }
                                    }
                                }
                            });

                            // Simulate real-time updates every 5 seconds by shifting values slightly
                            function simulateUpdate() {
                                for (let i = 0; i < labels.length; i++) {
                                    // small random walk + clamp
                                    borrowData[i] = Math.max(0, borrowData[i] + (Math.floor(Math.random() * 11) - 5));
                                    returnData[i] = Math.max(0, returnData[i] + (Math.floor(Math.random() * 11) - 5));
                                }
                                monthlyChart.data.datasets[0].data = borrowData;
                                monthlyChart.data.datasets[1].data = returnData;
                                monthlyChart.update('active');
                            }

                            // Update interval (5s) - you can increase/decrease as needed
                            const intervalMs = 5000;
                            const updater = setInterval(simulateUpdate, intervalMs);

                            // Clean up when navigating away (Turbo/SPA scenarios)
                            window.addEventListener('beforeunload', function () {
                                clearInterval(updater);
                            });
                        })();
                    </script>
                    @endpush

                    @endhasanyrole

                    {{-- KONTEN KHUSUS MAHASISWA --}}
                    @role('mahasiswa')
                    <h3 class="text-xl font-semibold mb-4 border-b pb-2 text-gray-700">Riwayat Peminjaman Terbaru Anda</h3>
                    
                    @if(isset($riwayat_pinjam) && $riwayat_pinjam->count() > 0)
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Judul Buku</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tgl Pinjam</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    @foreach($riwayat_pinjam as $transaksi)
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap">{{ $transaksi->buku->judul }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap">{{ $transaksi->tanggal_pinjam->format('d M Y') }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                                @if($transaksi->status == 'dipinjam') bg-yellow-100 text-yellow-800
                                                @elseif($transaksi->status == 'pending') bg-blue-100 text-blue-800
                                                @else bg-green-100 text-green-800 @endif">
                                                {{ ucfirst($transaksi->status) }}
                                            </span>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <p class="text-gray-500 p-4 border rounded-lg">Belum ada riwayat peminjaman.</p>
                        <a href="{{ route('buku.index') }}" class="mt-4 inline-block bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">
                            Cari Buku Sekarang
                        </a>
                    @endif
                    
                    @endrole
                </div>
            </div>
        </div>
    </div>
</x-app-layout>