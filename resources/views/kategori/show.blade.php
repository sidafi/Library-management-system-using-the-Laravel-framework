<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Detail Kategori') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h3 class="text-2xl font-semibold text-gray-700 mb-4">{{ $kategori->nama }}</h3>

                <div class="mb-4">
                    <strong>Jumlah Judul:</strong>
                    <span class="ml-2">{{ $kategori->jumlah_judul }}</span>
                </div>

                <div class="mb-4">
                    <strong>Jumlah Buku (total stok):</strong>
                    <span class="ml-2">{{ $kategori->jumlah_buku }}</span>
                </div>

                <div class="mb-4">
                    <strong>Daftar Buku dalam Kategori (judul - stok):</strong>
                    <ul class="list-disc list-inside mt-2">
                        @forelse($kategori->bukus as $buku)
                            <li>
                                {{ $buku->judul }} @if($buku->penulis) - {{ $buku->penulis }} @endif
                                <span class="text-sm text-gray-500">(stok: {{ $buku->stok }})</span>
                            </li>
                        @empty
                            <li class="text-gray-500">Belum ada buku terkait.</li>
                        @endforelse
                    </ul>
                </div>

                <div class="flex justify-end">
                    <a href="{{ route('kategori.index') }}" class="text-gray-600 hover:text-gray-900 mr-4">Kembali</a>
                    @can('update-kategori')
                        <a href="{{ route('admin.kategori.edit', $kategori) }}" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded-lg shadow-md">Edit</a>
                    @endcan
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
