<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Detail Peminjaman') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Informasi Peminjam</h3>
                        <div class="space-y-3">
                            <p><strong>Nama:</strong> {{ $peminjaman->user->name }}</p>
                            <p><strong>Email:</strong> {{ $peminjaman->user->email }}</p>
                            <p><strong>Role:</strong> {{ $peminjaman->user->roles->first()->name ?? 'N/A' }}</p>
                        </div>
                    </div>

                    <div>
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Informasi Buku</h3>
                        <div class="space-y-3">
                            <p><strong>Judul:</strong> {{ $peminjaman->buku->judul }}</p>
                            <p><strong>Penulis:</strong> {{ $peminjaman->buku->penulis }}</p>
                            <p><strong>Kategori:</strong> {{ $peminjaman->buku->kategori->nama }}</p>
                            <p><strong>ISBN:</strong> {{ $peminjaman->buku->isbn }}</p>
                        </div>
                    </div>
                </div>

                <div class="mt-8 pt-6 border-t">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Detail Peminjaman</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="space-y-3">
                            <p><strong>Tanggal Pinjam:</strong> {{ \Carbon\Carbon::parse($peminjaman->tanggal_pinjam)->format('d F Y') }}</p>
                            <p><strong>Tanggal Kembali:</strong>
                                @if($peminjaman->tanggal_kembali)
                                    {{ \Carbon\Carbon::parse($peminjaman->tanggal_kembali)->format('d F Y') }}
                                @else
                                    <span class="text-gray-500">Belum ditentukan</span>
                                @endif
                            </p>
                            <p><strong>Status:</strong>
                                <span class="px-2 py-1 inline-flex text-sm leading-5 font-semibold rounded-full
                                    @if($peminjaman->status === 'dipinjam') bg-blue-100 text-blue-800
                                    @elseif($peminjaman->status === 'dikembalikan') bg-green-100 text-green-800
                                    @elseif($peminjaman->status === 'terlambat') bg-red-100 text-red-800
                                    @endif">
                                    {{ ucfirst($peminjaman->status) }}
                                </span>
                            </p>
                        </div>

                        <div class="space-y-3">
                            @if($peminjaman->catatan)
                                <p><strong>Catatan:</strong> {{ $peminjaman->catatan }}</p>
                            @endif

                            @if($peminjaman->pengembalian)
                                <div class="mt-4 p-4 bg-gray-50 rounded-lg">
                                    <h4 class="font-semibold text-gray-900 mb-2">Informasi Pengembalian</h4>
                                    <p><strong>Tanggal Pengembalian:</strong> {{ \Carbon\Carbon::parse($peminjaman->pengembalian->tanggal_pengembalian)->format('d F Y') }}</p>
                                    @if($peminjaman->pengembalian->denda > 0)
                                        <p><strong>Denda:</strong> Rp {{ number_format($peminjaman->pengembalian->denda, 0, ',', '.') }}</p>
                                    @endif
                                    @if($peminjaman->pengembalian->catatan)
                                        <p><strong>Catatan Pengembalian:</strong> {{ $peminjaman->pengembalian->catatan }}</p>
                                    @endif
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="mt-8 pt-4 border-t flex justify-between">
                    @can('read-peminjaman')
                        <a href="{{ route('admin.peminjaman.index') }}" class="text-gray-600 hover:text-gray-900">← Kembali ke Daftar Peminjaman</a>
                    @else
                        <a href="{{ route('dashboard') }}" class="text-gray-600 hover:text-gray-900">← Kembali</a>
                    @endcan

                    @can('update-peminjaman')
                        <a href="{{ route('admin.peminjaman.edit', $peminjaman) }}" class="text-indigo-600 hover:text-indigo-900 font-medium">Edit Peminjaman</a>
                    @endcan
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
