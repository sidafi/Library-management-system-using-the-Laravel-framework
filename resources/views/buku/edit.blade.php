<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Buku') . ' : ' . $buku->judul }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <form action="{{ route('admin.buku.update', $buku) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        
                        {{-- ==================================
                             KOLOM KIRI
                        ================================== --}}
                        <div>

                            {{-- Judul --}}
                            <div class="mb-4">
                                <x-input-label for="judul" :value="__('Judul Buku')" />
                                <x-text-input id="judul" class="block mt-1 w-full" type="text" 
                                    name="judul" :value="old('judul', $buku->judul)" required autofocus />
                                <x-input-error :messages="$errors->get('judul')" class="mt-2" />
                            </div>

                            {{-- ISBN --}}
                            <div class="mb-4">
                                <x-input-label for="isbn" :value="__('ISBN (Harus Unik)')" />
                                <x-text-input id="isbn" class="block mt-1 w-full" type="text" 
                                    name="isbn" :value="old('isbn', $buku->isbn)" required />
                                <x-input-error :messages="$errors->get('isbn')" class="mt-2" />
                            </div>

                            {{-- Penulis --}}
                            <div class="mb-4">
                                <x-input-label for="penulis" :value="__('Penulis')" />
                                <x-text-input id="penulis" class="block mt-1 w-full" type="text" 
                                    name="penulis" :value="old('penulis', $buku->penulis)" required />
                                <x-input-error :messages="$errors->get('penulis')" class="mt-2" />
                            </div>

                            {{-- ==================================
                                  DESKRIPSI (BARU DITAMBAHKAN)
                            ================================== --}}
                            <div class="mb-4">
                                <x-input-label for="deskripsi" :value="__('Deskripsi Buku')" />
                                <textarea id="deskripsi" name="deskripsi" rows="4"
                                    class="block mt-1 w-full border-gray-300 rounded-md shadow-sm">{{ old('deskripsi', $buku->deskripsi) }}</textarea>
                                <x-input-error :messages="$errors->get('deskripsi')" class="mt-2" />
                            </div>

                        </div>


                        {{-- ==================================
                             KOLOM KANAN
                        ================================== --}}
                        <div>

                            {{-- Kategori --}}
                            <div class="mb-4">
                                <x-input-label for="kategori_id" :value="__('Kategori')" />
                                <select id="kategori_id" name="kategori_id" 
                                    class="block mt-1 w-full border-gray-300 rounded-md shadow-sm" required>
                                    
                                    <option value="">-- Pilih Kategori --</option>

                                    @foreach($kategoris as $kategori)
                                        <option value="{{ $kategori->id }}" 
                                            {{ old('kategori_id', $buku->kategori_id) == $kategori->id ? 'selected' : '' }}>
                                            {{ $kategori->nama }}
                                        </option>
                                    @endforeach
                                </select>
                                <x-input-error :messages="$errors->get('kategori_id')" class="mt-2" />
                            </div>

                            {{-- Stok --}}
                            <div class="mb-4">
                                <x-input-label for="stok" :value="__('Stok Saat Ini')" />
                                <x-text-input id="stok" class="block mt-1 w-full" type="number" 
                                    name="stok" :value="old('stok', $buku->stok)" required min="0" />
                                <x-input-error :messages="$errors->get('stok')" class="mt-2" />
                            </div>

                            {{-- Cover --}}
                            <div class="mb-4">
                                <x-input-label for="cover" :value="__('Ganti Cover Buku (Max 2MB)')" />
                                <input id="cover" type="file" name="cover" accept="image/*"
                                    class="block mt-1 w-full text-sm border rounded-lg bg-gray-50 cursor-pointer">
                                
                                <x-input-error :messages="$errors->get('cover')" class="mt-2" />

                                {{-- Tampilkan cover lama --}}
                                @if($buku->cover_buku)
                                    <p class="mt-2 text-sm text-gray-500">Cover saat ini:</p>
                                    <img src="{{ $buku->cover_url }}" 
                                        alt="Current Cover" 
                                        class="h-16 w-12 object-cover rounded mt-1">
                                @endif
                            </div>

                        </div>
                    </div>

                    {{-- Tombol --}}
                    <div class="flex items-center justify-end mt-6 pt-4 border-t">
                        <a href="{{ route('buku.index') }}" 
                           class="text-gray-600 hover:text-gray-900 mr-4">Batal</a>

                        <x-primary-button class="bg-indigo-600 hover:bg-indigo-700">
                            {{ __('Update Data') }}
                        </x-primary-button>
                    </div>

                </form>
            </div>
        </div>
    </div>
</x-app-layout>
