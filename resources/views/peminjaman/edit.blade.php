<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Peminjaman') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <form action="{{ route('peminjaman.update', $peminjaman) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <div class="mb-4">
                                <x-input-label for="user_id" :value="__('Pilih Mahasiswa')" />
                                <select id="user_id" name="user_id" class="block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required>
                                    <option value="">-- Pilih Mahasiswa --</option>
                                    @foreach($users as $user)
                                        <option value="{{ $user->id }}" {{ old('user_id', $peminjaman->user_id) == $user->id ? 'selected' : '' }}>
                                            {{ $user->name }} ({{ $user->email }})
                                        </option>
                                    @endforeach
                                </select>
                                <x-input-error :messages="$errors->get('user_id')" class="mt-2" />
                            </div>

                            <div class="mb-4">
                                <x-input-label for="buku_id" :value="__('Pilih Buku')" />
                                <select id="buku_id" name="buku_id" class="block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required>
                                    <option value="">-- Pilih Buku --</option>
                                    @foreach($bukus as $buku)
                                        <option value="{{ $buku->id }}" {{ old('buku_id', $peminjaman->buku_id) == $buku->id ? 'selected' : '' }}>
                                            {{ $buku->judul }} - {{ $buku->penulis }} (Stok: {{ $buku->stok }})
                                        </option>
                                    @endforeach
                                </select>
                                <x-input-error :messages="$errors->get('buku_id')" class="mt-2" />
                            </div>
                        </div>

                        <div>
                            <div class="mb-4">
                                <x-input-label for="tanggal_pinjam" :value="__('Tanggal Pinjam')" />
                                <x-text-input id="tanggal_pinjam" class="block mt-1 w-full" type="date" name="tanggal_pinjam" :value="old('tanggal_pinjam', $peminjaman->tanggal_pinjam)" required />
                                <x-input-error :messages="$errors->get('tanggal_pinjam')" class="mt-2" />
                            </div>

                            <div class="mb-4">
                                <x-input-label for="tanggal_kembali" :value="__('Tanggal Kembali')" />
                                <x-text-input id="tanggal_kembali" class="block mt-1 w-full" type="date" name="tanggal_kembali" :value="old('tanggal_kembali', $peminjaman->tanggal_kembali)" />
                                <x-input-error :messages="$errors->get('tanggal_kembali')" class="mt-2" />
                            </div>

                            <div class="mb-4">
                                <x-input-label for="status" :value="__('Status Peminjaman')" />
                                <select id="status" name="status" class="block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required>
                                    <option value="dipinjam" {{ old('status', $peminjaman->status) == 'dipinjam' ? 'selected' : '' }}>Dipinjam</option>
                                    <option value="dikembalikan" {{ old('status', $peminjaman->status) == 'dikembalikan' ? 'selected' : '' }}>Dikembalikan</option>
                                    <option value="terlambat" {{ old('status', $peminjaman->status) == 'terlambat' ? 'selected' : '' }}>Terlambat</option>
                                </select>
                                <x-input-error :messages="$errors->get('status')" class="mt-2" />
                            </div>

                            <div class="mb-4">
                                <x-input-label for="catatan" :value="__('Catatan')" />
                                <textarea id="catatan" name="catatan" rows="3" class="block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" placeholder="Tambahkan catatan jika diperlukan">{{ old('catatan', $peminjaman->catatan) }}</textarea>
                                <x-input-error :messages="$errors->get('catatan')" class="mt-2" />
                            </div>
                        </div>
                    </div>

                    <div class="flex items-center justify-end mt-6 pt-4 border-t">
                        <a href="{{ route('peminjaman.show', $peminjaman) }}" class="text-gray-600 hover:text-gray-900 mr-4">Batal</a>
                        <x-primary-button class="bg-indigo-600 hover:bg-indigo-700">
                            {{ __('Update Peminjaman') }}
                        </x-primary-button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        // Validasi tanggal kembali harus setelah tanggal pinjam
        document.getElementById('tanggal_pinjam').addEventListener('change', function() {
            const tanggalPinjam = this.value;
            const tanggalKembali = document.getElementById('tanggal_kembali');
            if (tanggalKembali.value && tanggalKembali.value <= tanggalPinjam) {
                tanggalKembali.value = '';
            }
            tanggalKembali.min = tanggalPinjam;
        });

        // Set minimum tanggal kembali saat load
        document.addEventListener('DOMContentLoaded', function() {
            const tanggalPinjam = document.getElementById('tanggal_pinjam').value;
            if (tanggalPinjam) {
                document.getElementById('tanggal_kembali').min = tanggalPinjam;
            }
        });
    </script>
</x-app-layout>
