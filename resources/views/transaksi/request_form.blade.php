<x-app-layout>
    <div class="py-12">
        <div class="max-w-md mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h3 class="text-2xl font-semibold mb-6 text-center">Ajukan Permintaan Peminjaman</h3>

                {{-- Form ini akan diakses dari halaman Buku/show.blade.php --}}
                <form action="{{ route('peminjaman.request') }}" method="POST">
                    @csrf
                    
                    {{-- Asumsi buku_id dikirim sebagai hidden field --}}
                    <input type="hidden" name="buku_id" value="{{ $buku->id }}">

                    <p class="mb-4 text-gray-700">Anda akan mengajukan peminjaman untuk buku:</p>
                    <div class="p-4 bg-blue-50 border border-blue-200 rounded-lg mb-6">
                        <p class="font-bold text-lg">{{ $buku->judul }}</p>
                        <p class="text-sm">Stok Tersedia: {{ $buku->stok }}</p>
                    </div>

                    @if ($buku->stok > 0)
                        <div class="flex items-center justify-end">
                            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-lg shadow-md">
                                Kirim Permintaan
                            </button>
                        </div>
                    @else
                        <div class="p-3 bg-red-100 text-red-700 rounded-lg font-semibold text-center">
                            Stok buku ini sedang tidak tersedia.
                        </div>
                    @endif
                </form>
            </div>
        </div>
    </div>
</x-app-layout>