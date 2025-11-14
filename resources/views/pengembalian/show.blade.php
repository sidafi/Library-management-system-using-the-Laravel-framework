<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Detail Pengembalian') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Informasi Peminjam</h3>
                        <div class="space-y-3">
                            <p><strong>Nama:</strong> {{ $pengembalian->peminjaman->user->name }}</p>
                            <p><strong>Email:</strong> {{ $pengembalian->peminjaman->user->email }}</p>
                            <p><strong>Role:</strong> {{ $pengembalian->peminjaman->user->roles->first()->name ?? 'N/A' }}</p>
                        </div>
                    </div>

                    <div>
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Informasi Buku</h3>
                        <div class="space-y-3">
                            <p><strong>Judul:</strong> {{ $pengembalian->peminjaman->buku->judul }}</p>
                            <p><strong>Penulis:</strong> {{ $pengembalian->peminjaman->buku->penulis }}</p>
                            <p><strong>Kategori:</strong> {{ $pengembalian->peminjaman->buku->kategori->nama }}</p>
                            <p><strong>ISBN:</strong> {{ $pengembalian->peminjaman->buku->isbn }}</p>
                        </div>
                    </div>
                </div>

                <div class="mt-8 pt-6 border-t">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Detail Pengembalian</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="space-y-3">
                            <p><strong>Tanggal Pinjam:</strong> {{ \Carbon\Carbon::parse($pengembalian->peminjaman->tanggal_pinjam)->format('d F Y') }}</p>
                            <p><strong>Tanggal Kembali (Rencana):</strong>
                                @if($pengembalian->peminjaman->tanggal_kembali)
                                    {{ \Carbon\Carbon::parse($pengembalian->peminjaman->tanggal_kembali)->format('d F Y') }}
                                @else
                                    <span class="text-gray-500">Belum ditentukan</span>
                                @endif
                            </p>
                            <p><strong>Tanggal Pengembalian (Aktual):</strong> {{ \Carbon\Carbon::parse($pengembalian->tanggal_pengembalian)->format('d F Y') }}</p>
                        </div>

                        <div class="space-y-3">
                            <p><strong>Status:</strong>
                                <span class="px-2 py-1 inline-flex text-sm leading-5 font-semibold rounded-full
                                    @if($pengembalian->status === 'dikembalikan') bg-green-100 text-green-800
                                    @elseif($pengembalian->status === 'terlambat') bg-red-100 text-red-800
                                    @endif">
                                    {{ ucfirst($pengembalian->status) }}
                                </span>
                            </p>
                            <p><strong>Denda:</strong>
                                @if($pengembalian->denda > 0)
                                    <span class="text-red-600 font-semibold">Rp {{ number_format($pengembalian->denda, 0, ',', '.') }}</span>
                                @else
                                    <span class="text-gray-500">Tidak ada denda</span>
                                @endif
                            </p>
                            @if($pengembalian->catatan)
                                <p><strong>Catatan:</strong> {{ $pengembalian->catatan }}</p>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Status Peminjaman -->
                <div class="mt-6 p-4 bg-blue-50 rounded-lg">
                    <h4 class="font-semibold text-blue-900 mb-2">Status Peminjaman</h4>
                    <p class="text-blue-800">
                        Status peminjaman telah diperbarui menjadi: <strong>{{ ucfirst($pengembalian->peminjaman->status) }}</strong>
                    </p>
                    <p class="text-sm text-blue-600 mt-1">
                        Buku telah dikembalikan dan stok telah diperbarui.
                    </p>
                </div>

                <div class="mt-8 pt-4 border-t flex justify-between">
                    @can('read-pengembalian')
                        <a href="{{ route('admin.pengembalian.index') }}" class="text-gray-600 hover:text-gray-900">← Kembali ke Daftar Pengembalian</a>
                    @else
                        <a href="{{ route('dashboard') }}" class="text-gray-600 hover:text-gray-900">← Kembali</a>
                    @endcan

                    <a href="{{ route('pengembalian.edit', $pengembalian) }}" class="text-indigo-600 hover:text-indigo-900 font-medium">Edit Pengembalian</a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
