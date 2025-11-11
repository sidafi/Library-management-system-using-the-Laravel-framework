<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Pengembalian') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <form action="{{ route('pengembalian.update', $pengembalian) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <div class="mb-4">
                                <x-input-label for="peminjaman_id" :value="__('Peminjaman')" />
                                <select id="peminjaman_id" name="peminjaman_id" class="block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm bg-gray-100" disabled>
                                    <option value="{{ $pengembalian->peminjaman_id }}" selected>
                                        {{ $pengembalian->peminjaman->user->name }} - {{ $pengembalian->peminjaman->buku->judul }}
                                    </option>
                                </select>
                                <input type="hidden" name="peminjaman_id" value="{{ $pengembalian->peminjaman_id }}">
                                <p class="text-xs text-gray-500 mt-1">Peminjaman tidak dapat diubah</p>
                            </div>

                            <div class="mb-4">
                                <x-input-label for="tanggal_pengembalian" :value="__('Tanggal Pengembalian')" />
                                <x-text-input id="tanggal_pengembalian" class="block mt-1 w-full" type="date" name="tanggal_pengembalian" :value="old('tanggal_pengembalian', $pengembalian->tanggal_pengembalian)" required />
                                <x-input-error :messages="$errors->get('tanggal_pengembalian')" class="mt-2" />
                            </div>
                        </div>

                        <div>
                            <div class="mb-4">
                                <x-input-label for="denda" :value="__('Denda (Rp)')" />
                                <x-text-input id="denda" class="block mt-1 w-full" type="number" name="denda" :value="old('denda', $pengembalian->denda)" min="0" step="1000" />
                                <x-input-error :messages="$errors->get('denda')" class="mt-2" />
                                <p class="text-xs text-gray-500 mt-1">Denda akan dihitung otomatis jika terlambat (Rp 1.000/hari)</p>
                            </div>

                            <div class="mb-4">
                                <x-input-label for="status" :value="__('Status Pengembalian')" />
                                <select id="status" name="status" class="block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required>
                                    <option value="dikembalikan" {{ old('status', $pengembalian->status) == 'dikembalikan' ? 'selected' : '' }}>Dikembalikan</option>
                                    <option value="terlambat" {{ old('status', $pengembalian->status) == 'terlambat' ? 'selected' : '' }}>Terlambat</option>
                                </select>
                                <x-input-error :messages="$errors->get('status')" class="mt-2" />
                            </div>

                            <div class="mb-4">
                                <x-input-label for="catatan" :value="__('Catatan Pengembalian')" />
                                <textarea id="catatan" name="catatan" rows="3" class="block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" placeholder="Tambahkan catatan jika diperlukan">{{ old('catatan', $pengembalian->catatan) }}</textarea>
                                <x-input-error :messages="$errors->get('catatan')" class="mt-2" />
                            </div>
                        </div>
                    </div>

                    <!-- Info Peminjaman -->
                    <div class="mt-6 p-4 bg-gray-50 rounded-lg">
                        <h4 class="font-semibold text-gray-900 mb-2">Informasi Peminjaman</h4>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                            <div>
                                <p><strong>Peminjam:</strong> {{ $pengembalian->peminjaman->user->name }}</p>
                                <p><strong>Buku:</strong> {{ $pengembalian->peminjaman->buku->judul }}</p>
                            </div>
                            <div>
                                <p><strong>Tanggal Pinjam:</strong> {{ \Carbon\Carbon::parse($pengembalian->peminjaman->tanggal_pinjam)->format('d F Y') }}</p>
                                <p><strong>Tanggal Kembali (Rencana):</strong>
                                    @if($pengembalian->peminjaman->tanggal_kembali)
                                        {{ \Carbon\Carbon::parse($pengembalian->peminjaman->tanggal_kembali)->format('d F Y') }}
                                    @else
                                        <span class="text-gray-500">Belum ditentukan</span>
                                    @endif
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="flex items-center justify-end mt-6 pt-4 border-t">
                        <a href="{{ route('pengembalian.show', $pengembalian) }}" class="text-gray-600 hover:text-gray-900 mr-4">Batal</a>
                        <x-primary-button class="bg-indigo-600 hover:bg-indigo-700">
                            {{ __('Update Pengembalian') }}
                        </x-primary-button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        // Auto calculate denda when tanggal_pengembalian changes
        document.getElementById('tanggal_pengembalian').addEventListener('change', function() {
            const tanggalKembali = '{{ $pengembalian->peminjaman->tanggal_kembali }}';

            if (tanggalKembali && this.value) {
                const returnDate = new Date(this.value);
                const dueDate = new Date(tanggalKembali);

                if (returnDate > dueDate) {
                    const daysLate = Math.ceil((returnDate - dueDate) / (1000 * 60 * 60 * 24));
                    const denda = daysLate * 1000; // Rp 1000 per hari
                    document.getElementById('denda').value = denda;
                } else {
                    document.getElementById('denda').value = 0;
                }
            }
        });
    </script>
</x-app-layout>
