<header class="sticky top-0 z-30 bg-white/80 backdrop-blur-sm border-b border-slate-200">
    <div class="flex items-center justify-between h-16 px-6">
        <div class="flex items-center gap-3">
            <button @click="sidebarOpen = !sidebarOpen" class="lg:hidden p-2 rounded-md hover:bg-slate-100 transition">
                <!-- menu icon -->
                <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-slate-700" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                </svg>
            </button>

            <nav class="hidden sm:flex items-center text-sm text-slate-600 space-x-2">
                <a href="{{ route('dashboard') }}" class="hover:text-primary-600 transition">Home</a>
                <span>/</span>
                <span class="text-slate-900 font-medium">{{ ucfirst(request()->route()->getName() ?? 'Dashboard') }}</span>
            </nav>
        </div>

        <div class="flex items-center gap-4">
            <!-- search -->
            <div class="hidden md:block relative">
                <input type="text" placeholder="Cari buku..." class="w-56 pl-10 pr-3 py-2 rounded-lg border border-slate-200 bg-slate-50 text-sm focus:outline-none focus:ring-2 focus:ring-primary-200 transition" />
                <svg xmlns="http://www.w3.org/2000/svg" class="absolute left-3 top-2.5 w-5 h-5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
            </div>

            <!-- user -->
            <div x-data="{ open: false }" class="relative">
                <button @click="open = !open" class="flex items-center gap-3 px-3 py-2 rounded-lg hover:bg-slate-100 transition">
                    <div class="w-9 h-9 rounded-full bg-gradient-to-br from-primary-400 to-accent-400 flex items-center justify-center text-white font-semibold">
                        {{ strtoupper(substr(Auth::user()->name ?? 'SU', 0, 2)) }}
                    </div>
                    <div class="hidden sm:flex flex-col items-start text-left">
                        <span class="text-sm font-medium text-slate-800">{{ Auth::user()->name ?? 'Super Admin' }}</span>
                        <span class="text-xs text-slate-500">Admin</span>
                    </div>
                    <svg xmlns="http://www.w3.org/2000/svg" :class="{ 'rotate-180': open }" class="w-4 h-4 text-slate-500 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>

                <div x-show="open" @click.outside="open = false" x-transition class="absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-lg border border-slate-200 z-50">
                    <div class="p-3 border-b border-slate-100">
                        <div class="text-sm font-medium text-slate-900">{{ Auth::user()->name ?? 'Super Admin' }}</div>
                        <div class="text-xs text-slate-500">{{ Auth::user()->email ?? 'admin@example.com' }}</div>
                    </div>
                    <div class="p-2">
                        <a href="{{ route('profile.edit') }}" class="block px-3 py-2 text-sm hover:bg-slate-50 rounded">Edit Profil</a>
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="w-full text-left px-3 py-2 text-sm text-rose-600 hover:bg-rose-50 rounded">Logout</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</header>
