<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Proses Pengembalian Buku') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <form action="{{ route('pengembalian.store') }}" method="POST">
                    @csrf

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <div class="mb-4">
                                <x-input-label for="peminjaman_id" :value="__('Pilih Peminjaman yang Akan Dikembalikan')" />
                                <select id="peminjaman_id" name="peminjaman_id" class="block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required>
                                    <option value="">-- Pilih Peminjaman --</option>
                                    @foreach($peminjamans as $peminjaman)
                                        <option value="{{ $peminjaman->id }}" {{ old('peminjaman_id') == $peminjaman->id ? 'selected' : '' }}
                                                data-tanggal-kembali="{{ $peminjaman->tanggal_kembali }}"
                                                data-tanggal-pinjam="{{ $peminjaman->tanggal_pinjam }}">
                                            {{ $peminjaman->user->name }} - {{ $peminjaman->buku->judul }}
                                            (Pinjam: {{ \Carbon\Carbon::parse($peminjaman->tanggal_pinjam)->format('d/m/Y') }})
                                        </option>
                                    @endforeach
                                </select>
                                <x-input-error :messages="$errors->get('peminjaman_id')" class="mt-2" />
                            </div>

                            <div class="mb-4">
                                <x-input-label for="tanggal_pengembalian" :value="__('Tanggal Pengembalian')" />
                                <x-text-input id="tanggal_pengembalian" class="block mt-1 w-full" type="date" name="tanggal_pengembalian" :value="old('tanggal_pengembalian', date('Y-m-d'))" required />
                                <x-input-error :messages="$errors->get('tanggal_pengembalian')" class="mt-2" />
                            </div>
                        </div>

                        <div>
                            <div class="mb-4">
                                <x-input-label for="denda" :value="__('Denda (Rp)')" />
                                <x-text-input id="denda" class="block mt-1 w-full" type="number" name="denda" :value="old('denda', 0)" min="0" step="1000" />
                                <x-input-error :messages="$errors->get('denda')" class="mt-2" />
                                <p class="text-xs text-gray-500 mt-1">Denda akan dihitung otomatis jika terlambat (Rp 1.000/hari)</p>
                            </div>

                            <div class="mb-4">
                                <x-input-label for="catatan" :value="__('Catatan Pengembalian (Opsional)')" />
                                <textarea id="catatan" name="catatan" rows="3" class="block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" placeholder="Tambahkan catatan jika diperlukan">{{ old('catatan') }}</textarea>
                                <x-input-error :messages="$errors->get('catatan')" class="mt-2" />
                            </div>
                        </div>
                    </div>

                    <!-- Preview Info -->
                    <div id="preview-info" class="mt-6 p-4 bg-gray-50 rounded-lg hidden">
                        <h4 class="font-semibold text-gray-900 mb-2">Informasi Peminjaman</h4>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                            <div>
                                <p><strong>Peminjam:</strong> <span id="preview-peminjam"></span></p>
                                <p><strong>Buku:</strong> <span id="preview-buku"></span></p>
                            </div>
                            <div>
                                <p><strong>Tanggal Pinjam:</strong> <span id="preview-tanggal-pinjam"></span></p>
                                <p><strong>Tanggal Kembali:</strong> <span id="preview-tanggal-kembali"></span></p>
                            </div>
                        </div>
                        <div class="mt-2">
                            <p><strong>Status:</strong> <span id="preview-status" class="px-2 py-1 text-xs rounded-full"></span></p>
                        </div>
                    </div>

                    <div class="flex items-center justify-end mt-6 pt-4 border-t">
                        <a href="{{ route('admin.pengembalian.index') }}" class="text-gray-600 hover:text-gray-900 mr-4">Batal</a>
                        <x-primary-button class="bg-emerald-600 hover:bg-emerald-700">
                            {{ __('Proses Pengembalian') }}
                        </x-primary-button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        document.getElementById('peminjaman_id').addEventListener('change', function() {
            const selectedOption = this.options[this.selectedIndex];
            const previewInfo = document.getElementById('preview-info');

            if (this.value) {
                const tanggalKembali = selectedOption.getAttribute('data-tanggal-kembali');
                const tanggalPinjam = selectedOption.getAttribute('data-tanggal-pinjam');
                const text = selectedOption.textContent;

                // Parse info from text
                const parts = text.split(' - ');
                const peminjam = parts[0];
                const buku = parts[1].split(' (Pinjam: ')[0];

                document.getElementById('preview-peminjam').textContent = peminjam;
                document.getElementById('preview-buku').textContent = buku;
                document.getElementById('preview-tanggal-pinjam').textContent = new Date(tanggalPinjam).toLocaleDateString('id-ID');
                document.getElementById('preview-tanggal-kembali').textContent = tanggalKembali ? new Date(tanggalKembali).toLocaleDateString('id-ID') : 'Belum ditentukan';

                // Calculate status
                const today = new Date();
                const returnDate = tanggalKembali ? new Date(tanggalKembali) : null;
                const statusEl = document.getElementById('preview-status');

                if (!returnDate) {
                    statusEl.textContent = 'Belum ditentukan tanggal kembali';
                    statusEl.className = 'px-2 py-1 text-xs rounded-full bg-yellow-100 text-yellow-800';
                } else if (today > returnDate) {
                    statusEl.textContent = 'Terlambat';
                    statusEl.className = 'px-2 py-1 text-xs rounded-full bg-red-100 text-red-800';
                } else {
                    statusEl.textContent = 'Tepat Waktu';
                    statusEl.className = 'px-2 py-1 text-xs rounded-full bg-green-100 text-green-800';
                }

                previewInfo.classList.remove('hidden');
            } else {
                previewInfo.classList.add('hidden');
            }
        });

        // Auto calculate denda
        document.getElementById('tanggal_pengembalian').addEventListener('change', function() {
            const selectedOption = document.getElementById('peminjaman_id').options[document.getElementById('peminjaman_id').selectedIndex];
            const tanggalKembali = selectedOption ? selectedOption.getAttribute('data-tanggal-kembali') : null;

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
