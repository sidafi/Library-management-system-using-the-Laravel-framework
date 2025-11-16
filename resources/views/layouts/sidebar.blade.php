<!-- Sidebar -->
<aside
    x-show="sidebarOpen"
    x-transition:enter="transition transform ease-out duration-300"
    x-transition:enter-start="-translate-x-6 opacity-0"
    x-transition:enter-end="translate-x-0 opacity-100"
    x-transition:leave="transition transform ease-in duration-200"
    x-transition:leave-end="-translate-x-6 opacity-0"
    class="fixed left-0 top-0 h-screen w-64 bg-white/95 backdrop-blur-sm border-r border-slate-200 z-40 shadow-lg"
    style="backdrop-filter: blur(6px);"
>
    <div class="flex flex-col h-full">
        <!-- Logo / Header -->
        <div class="flex items-center gap-3 px-6 h-20 border-b border-slate-200">
            <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-primary-500 to-accent-500 flex items-center justify-center text-white text-xl font-semibold shadow-sm">
                <!-- SVG logo (simple book icon) -->
                <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6v12m-6 0a6 6 0 016-6 6 6 0 016 6" />
                </svg>
            </div>
            <div>
                <div class="text-lg font-semibold text-slate-800">Perpustakaan</div>
                <div class="text-xs text-slate-500 -mt-0.5">Management System</div>
            </div>
        </div>

        <!-- User short -->
        <div class="px-4 py-4 border-b border-slate-100 flex items-center gap-3">
            <div class="w-10 h-10 rounded-full bg-gradient-to-br from-primary-400 to-accent-400 flex items-center justify-center text-white font-semibold">
                {{ strtoupper(substr(Auth::user()->name ?? 'SU', 0, 2)) }}
            </div>
            <div class="text-sm">
                <div class="font-medium text-slate-800">{{ Auth::user()->name ?? 'Super Admin' }}</div>
                <div class="text-xs text-slate-500">Admin</div>
            </div>
        </div>

        <!-- Menu -->
        <nav class="flex-1 overflow-auto px-2 py-4 space-y-1 custom-scrollbar">
            @php
                $menu = [
                    ['route' => 'dashboard', 'label' => 'Dashboard', 'icon' => 'M3 12h18M3 6h18M3 18h18'],
                    ['route' => 'buku.index', 'label' => 'Koleksi Buku', 'icon' => 'M12 20l9-5-9-5-9 5 9 5z'],
                    ['route' => 'kategori.index', 'label' => 'Kategori', 'icon' => 'M3 7h18M3 12h18M3 17h18'],
                    ['route' => 'anggota.index', 'label' => 'Manajemen Anggota', 'icon' => 'M16 11a4 4 0 10-8 0v1h8v-1z'],
                    ['route' => 'transaksi.index', 'label' => 'Transaksi', 'icon' => 'M12 8v8m4-4H8'],
                    ['route' => 'laporan.index', 'label' => 'Laporan', 'icon' => 'M9 17v-6a2 2 0 012-2h2a2 2 0 012 2v6'],
                    ['route' => 'users.index', 'label' => 'Konfigurasi RBAC', 'icon' => 'M12 2v4']
                ];
            @endphp

            @foreach($menu as $item)
                @php $active = request()->routeIs($item['route']) || (Str::startsWith(request()->route()->getName(), explode('.', $item['route'])[0])); @endphp
                <a href="{{ route($item['route']) }}"
                   class="flex items-center gap-3 px-4 py-3 rounded-lg text-sm font-medium transition-all duration-200
                          {{ $active ? 'bg-gradient-to-r from-primary-50 to-accent-50 text-primary-600 shadow-sm' : 'text-slate-700 hover:bg-slate-100' }}">
                    <span class="w-8 h-8 flex items-center justify-center rounded-lg {{ $active ? 'bg-primary-100 text-primary-600' : 'bg-slate-100 text-slate-600' }}">
                        <!-- inline simple icon using path -->
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="{{ $item['icon'] }}" />
                        </svg>
                    </span>
                    <span>{{ $item['label'] }}</span>
                </a>
            @endforeach
        </nav>

        <!-- Logout -->
        <div class="p-4 border-t border-slate-100">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="w-full flex items-center gap-3 px-4 py-2 rounded-lg text-sm text-rose-600 hover:bg-rose-50 transition">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 16l4-4m0 0l-4-4m4 4H7" />
                    </svg>
                    Logout
                </button>
            </form>
        </div>
    </div>
</aside>
