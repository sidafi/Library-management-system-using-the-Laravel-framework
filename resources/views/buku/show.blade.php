<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Detail Buku') . ' : ' . $buku->judul }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

                    {{-- COVER BUKU --}}
                    <div class="md:col-span-1">
                        <img src="{{ $buku->cover_url }}" 
                             alt="Cover" 
                             class="w-full h-auto object-cover rounded-lg shadow-md">

                        {{-- Opsi Peminjaman --}}
                        @can('request-peminjaman')
                        <div class="mt-4">
                            @if ($buku->stok > 0)
                                <form action="{{ route('peminjaman.request') }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="buku_id" value="{{ $buku->id }}">
                                    @role('mahasiswa')
                                    <button type="submit" 
                                            class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 rounded-lg">
                                        Ajukan Peminjaman
                                    </button>
                                    @endrole
                                </form>
                            @else
                                <p class="text-red-600 font-semibold text-center p-2 border border-red-300 bg-red-50 rounded-lg">
                                    Stok Habis
                                </p>
                            @endif
                        </div>
                        @endcan
                    </div>

                    {{-- DETAIL BUKU --}}
                    <div class="md:col-span-2">
                        <h1 class="text-3xl font-extrabold text-gray-900 mb-4">{{ $buku->judul }}</h1>

                        <div class="space-y-3">
                            <p><strong>Penulis:</strong> {{ $buku->penulis }}</p>
                            <p><strong>Kategori:</strong> {{ $buku->kategori->nama }}</p>
                            <p><strong>ISBN:</strong> {{ $buku->isbn }}</p>

                            <p><strong>Stok Tersedia:</strong>
                                <span class="px-3 py-1 inline-flex text-lg leading-5 font-bold rounded-full 
                                    @if($buku->stok > 5) 
                                        bg-green-100 text-green-800 
                                    @else 
                                        bg-yellow-100 text-yellow-800 
                                    @endif
                                ">
                                    {{ $buku->stok }}
                                </span>
                            </p>

                            {{-- DESKRIPSI BUKU --}}
                            <p class="pt-4 text-gray-600">
                                <strong>Deskripsi:</strong><br>
                                {{ $buku->deskripsi ?? '-' }}
                            </p>
                        </div>

                        @can('update-buku')
                        <div class="mt-8 pt-4 border-t">
                            <a href="{{ route('admin.buku.edit', $buku) }}" 
                               class="text-indigo-600 hover:text-indigo-900 font-medium">
                                Edit Data Buku
                            </a>
                        </div>
                        @endcan
                        <div class="flex justify-end">
                        <a href="{{ route('buku.index') }}" class="text-gray-600 hover:text-gray-900 mr-4">Kembali</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
