<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            @if(Auth::user()->hasRole('mahasiswa'))
                {{ __('Ajukan Peminjaman') }}
            @else
                {{ __('Tambah Peminjaman Baru') }}
            @endif
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <form action="{{ route('peminjaman.store') }}" method="POST">
                    @csrf

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            @if(Auth::user()->hasRole('mahasiswa'))
                                <!-- Mahasiswa hanya bisa meminjam untuk diri sendiri -->
                                <div class="mb-4">
                                    <x-input-label for="user_name" :value="__('Peminjam')" />
                                    <x-text-input id="user_name" class="block mt-1 w-full bg-gray-100" type="text" value="{{ Auth::user()->name }}" readonly />
                                    <input type="hidden" name="user_id" value="{{ Auth::id() }}">
                                </div>
                            @else
                                <!-- Admin/Petugas bisa memilih user -->
                                <div class="mb-4">
                                    <x-input-label for="user_id" :value="__('Pilih Mahasiswa')" />
                                    <select id="user_id" name="user_id" class="block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required>
                                        <option value="">-- Pilih Mahasiswa --</option>
                                        @foreach($users ?? [] as $user)
                                            <option value="{{ $user->id }}" {{ old('user_id') == $user->id ? 'selected' : '' }}>{{ $user->name }} ({{ $user->email }})</option>
                                        @endforeach
                                    </select>
                                    <x-input-error :messages="$errors->get('user_id')" class="mt-2" />
                                </div>
                            @endif

                            <div class="mb-4">
                                <x-input-label for="buku_id" :value="__('Pilih Buku')" />
                                <select id="buku_id" name="buku_id" class="block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required>
                                    <option value="">-- Pilih Buku --</option>
                                    @foreach($bukus as $buku)
                                        <option value="{{ $buku->id }}" {{ old('buku_id') == $buku->id ? 'selected' : '' }}
                                                data-stok="{{ $buku->stok }}"
                                                @if($buku->stok <= 0) disabled class="text-gray-400" @endif>
                                            {{ $buku->judul }} - {{ $buku->penulis }} (Stok: {{ $buku->stok }})
                                        </option>
                                    @endforeach
                                </select>
                                <x-input-error :messages="$errors->get('buku_id')" class="mt-2" />
                                <p class="text-xs text-gray-500 mt-1">Hanya buku dengan stok tersedia yang dapat dipilih</p>
                            </div>
                        </div>

                        <div>
                            <div class="mb-4">
                                <x-input-label for="tanggal_pinjam" :value="__('Tanggal Pinjam')" />
                                <x-text-input id="tanggal_pinjam" class="block mt-1 w-full" type="date" name="tanggal_pinjam" :value="old('tanggal_pinjam', date('Y-m-d'))" required />
                                <x-input-error :messages="$errors->get('tanggal_pinjam')" class="mt-2" />
                            </div>

                            <div class="mb-4">
                                <x-input-label for="tanggal_kembali" :value="__('Tanggal Kembali (Opsional)')" />
                                <x-text-input id="tanggal_kembali" class="block mt-1 w-full" type="date" name="tanggal_kembali" :value="old('tanggal_kembali')" />
                                <x-input-error :messages="$errors->get('tanggal_kembali')" class="mt-2" />
                                <p class="text-xs text-gray-500 mt-1">Kosongkan jika belum menentukan tanggal kembali</p>
                            </div>

                            <div class="mb-4">
                                <x-input-label for="catatan" :value="__('Catatan (Opsional)')" />
                                <textarea id="catatan" name="catatan" rows="3" class="block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" placeholder="Tambahkan catatan jika diperlukan">{{ old('catatan') }}</textarea>
                                <x-input-error :messages="$errors->get('catatan')" class="mt-2" />
                            </div>
                        </div>
                    </div>

                    <div class="flex items-center justify-end mt-6 pt-4 border-t">
                        @if(Auth::user()->hasRole('mahasiswa'))
                            <a href="{{ route('dashboard') }}" class="text-gray-600 hover:text-gray-900 mr-4">Batal</a>
                            <x-primary-button class="bg-emerald-600 hover:bg-emerald-700">
                                {{ __('Ajukan Peminjaman') }}
                            </x-primary-button>
                        @else
                            <a href="{{ route('admin.peminjaman.index') }}" class="text-gray-600 hover:text-gray-900 mr-4">Batal</a>
                            <x-primary-button class="bg-emerald-600 hover:bg-emerald-700">
                                {{ __('Simpan Peminjaman') }}
                            </x-primary-button>
                        @endif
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
            document.getElementById('tanggal_kembali').min = tanggalPinjam;
        });
    </script>
</x-app-layout>
