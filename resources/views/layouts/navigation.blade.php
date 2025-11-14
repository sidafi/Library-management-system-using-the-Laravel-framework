 <nav x-data="{ open: false }" class="bg-white border-b border-gray-100 shadow">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex">
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}" class="flex items-center space-x-2 text-emerald-600 font-bold text-lg">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                          <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.5v11m4-11v11m-8-11v11M5 19h14a2 2 0 002-2v-1a2 2 0 00-2-2H5a2 2 0 00-2 2v1a2 2 0 002 2z" />
                        </svg>
                        <span>Perpustakaan</span>
                    </a>
                </div>

        <div class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex">
            <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                {{ __('Dashboard') }}
            </x-nav-link>

            {{-- BUKU (Read access untuk semua user, CRUD untuk Petugas/Admin) --}}
            @can('read-buku')
            <x-nav-link :href="route('buku.index')" :active="request()->routeIs('buku.index')">
                {{ __('Koleksi Buku') }}
            </x-nav-link>
            @endcan

            {{-- KATEGORI (Read untuk Mahasiswa, CRUD untuk Petugas & Admin) --}}
            @can('read-kategori')
            <x-nav-link :href="route('kategori.index')" :active="request()->routeIs('kategori.*') || request()->routeIs('admin.kategori.*')">
                {{ __('Kategori') }}
            </x-nav-link>
            @endcan

            {{-- ANGGOTA (CRUD Sendiri untuk Mahasiswa, Read/CRUD untuk Petugas & Admin) --}}
            @if(Auth::user()->hasRole('mahasiswa'))
            @can('manage-own-profile')
            <x-nav-link :href="route('anggota.myProfile')" :active="request()->routeIs('anggota.myProfile') || request()->routeIs('anggota.editMyProfile')">
                {{ __('Profil Saya') }}
            </x-nav-link>
            @endcan
            @endif
            @role('petugas')
                @can('read-anggota')
                    <x-nav-link :href="route('anggota.index')" :active="request()->routeIs('anggota.index')">
                        {{ __('Manajemen Anggota') }}
                    </x-nav-link>
                @endcan
            @endrole

            @can('manage-anggota')
            <x-nav-link :href="route('anggota.index')" :active="request()->routeIs('anggota.index')">
                {{ __('Manajemen Anggota') }}
            </x-nav-link>
            @endcan

            {{-- PEMINJAMAN (Create untuk Mahasiswa, CRUD untuk Petugas & Admin) --}}
            @if(Auth::user()->hasRole('mahasiswa'))
            @can('create-peminjaman')
            <x-nav-link :href="route('peminjaman.create')" :active="request()->routeIs('peminjaman.create')">
                {{ __('Ajukan Peminjaman') }}
            </x-nav-link>
            @endcan
            @endif

                    {{-- TRANSAKSI (Khusus Petugas & Admin) --}}
                    @can('manage-transaksi')
                    <x-nav-link :href="route('transaksi.index')" :active="request()->routeIs('transaksi.*')">
                        {{ __('Manajemen Transaksi') }} {{-- Ubah label menjadi lebih umum --}}
                    </x-nav-link>
                    @endcan

                    {{-- LAPORAN (Khusus Petugas & Admin) --}}
                    @can('read-laporan')
                    <x-nav-link :href="route('laporan.index')" :active="request()->routeIs('laporan.*')">
                        {{ __('Laporan') }}
                    </x-nav-link>
                    @endcan

                    {{-- MENU KHUSUS ADMIN (User & Role) --}}
                    @can('manage-user-role')
                    <x-nav-link :href="route('users.index')" :active="request()->routeIs('users.*') || request()->routeIs('roles.*')">
                        {{ __('Konfigurasi RBAC') }}
                    </x-nav-link>
                    @endcan
                </div>
            </div>

            <div class="hidden sm:flex sm:items-center sm:ms-6">
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-gray-500 bg-white hover:text-gray-700 focus:outline-none transition ease-in-out duration-150">
                            <div>{{ Auth::user()->name }}</div>
                            <div class="ms-1">
                                <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </div>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')">
                            {{ __('Profile') }}
                        </x-dropdown-link>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-dropdown-link :href="route('logout')"
                                    onclick="event.preventDefault();
                                                this.closest('form').submit();">
                                {{ __('Log Out') }}
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 hover:text-gray-500 hover:bg-gray-100 focus:outline-none focus:bg-gray-100 focus:text-gray-500 transition duration-150 ease-in-out">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden">
        <div class="pt-2 pb-3 space-y-1">
            <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                {{ __('Dashboard') }}
            </x-responsive-nav-link>

            {{-- BUKU --}}
            @can('read-buku')
            <x-responsive-nav-link :href="route('buku.index')" :active="request()->routeIs('buku.index')">
                {{ __('Koleksi Buku') }}
            </x-responsive-nav-link>
            @endcan

            {{-- KATEGORI --}}
            @can('read-kategori')
            <x-responsive-nav-link :href="route('kategori.index')" :active="request()->routeIs('kategori.*') || request()->routeIs('admin.kategori.*')">
                {{ __('Kategori') }}
            </x-responsive-nav-link>
            @endcan

            {{-- ANGGOTA --}}
            @if(Auth::user()->hasRole('mahasiswa'))
            @can('manage-own-profile')
            <x-responsive-nav-link :href="route('anggota.myProfile')" :active="request()->routeIs('anggota.myProfile') || request()->routeIs('anggota.editMyProfile')">
                {{ __('Profil Saya') }}
            </x-responsive-nav-link>
            @endcan
            @endif
            @can('read-anggota')
            <x-responsive-nav-link :href="route('anggota.index')" :active="request()->routeIs('anggota.index')">
                {{ __('Manajemen Anggota') }}
            </x-responsive-nav-link>
            @endcan

            {{-- PEMINJAMAN --}}
            @if(Auth::user()->hasRole('mahasiswa'))
            @can('create-peminjaman')
            <x-responsive-nav-link :href="route('peminjaman.create')" :active="request()->routeIs('peminjaman.create')">
                {{ __('Ajukan Peminjaman') }}
            </x-responsive-nav-link>
            @endcan
            @endif

            {{-- TRANSAKSI --}}
            @can('manage-transaksi')
            <x-responsive-nav-link :href="route('transaksi.index')" :active="request()->routeIs('transaksi.*')">
                {{ __('Manajemen Transaksi') }}
            </x-responsive-nav-link>
            @endcan

            {{-- LAPORAN --}}
            @can('read-laporan')
            <x-responsive-nav-link :href="route('laporan.index')" :active="request()->routeIs('laporan.*')">
                {{ __('Laporan') }}
            </x-responsive-nav-link>
            @endcan
        </div>

        <div class="pt-4 pb-1 border-t border-gray-200">
            <div class="px-4">
                <div class="font-medium text-base text-gray-800">{{ Auth::user()->name }}</div>
                <div class="font-medium text-sm text-gray-500">{{ Auth::user()->email }}</div>
            </div>

            <div class="mt-3 space-y-1">
                <x-responsive-nav-link :href="route('profile.edit')">
                    {{ __('Profile') }}
                </x-responsive-nav-link>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <x-responsive-nav-link :href="route('logout')"
                            onclick="event.preventDefault();
                                        this.closest('form').submit();">
                        {{ __('Log Out') }}
                    </x-responsive-nav-link>
                </form>
            </div>
        </div>
    </div>
</nav>