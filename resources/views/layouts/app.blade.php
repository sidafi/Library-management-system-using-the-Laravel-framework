<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />

    <title>{{ config('app.name', 'Perpustakaan') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Optional icons (Heroicons already used inline) -->
    <script src="https://kit.fontawesome.com/your-kit-id.js" crossorigin="anonymous" defer></script>

    <!-- Vite / Tailwind -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Alpine -->
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
</head>
<body class="font-inter antialiased bg-gradient-to-br from-indigo-100 via-purple-50 to-pink-100 text-slate-800">
    <div x-data="{ sidebarOpen: window.innerWidth >= 1024 }"
         @resize.window="sidebarOpen = window.innerWidth >= 1024"
         class="min-h-screen flex">

        <!-- SIDEBAR -->
        @include('layouts.sidebar')

        <!-- MAIN -->
        <div :class="sidebarOpen ? 'ml-64' : 'ml-0'" class="flex-1 transition-all duration-300 min-h-screen">
            <!-- TOPBAR -->
            @include('layouts.topbar')

            <!-- HEADER (optional slot) -->
            @isset($header)
                <header class="bg-white/60 border-b border-slate-200">
                    <div class="max-w-full mx-auto py-4 px-6">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <!-- CONTENT -->
            <main class="p-6">
                {{ $slot ?? '' }}
            </main>

            <!-- FOOTER -->
            <footer class="mt-8 py-6 text-center text-sm text-slate-500">
                &copy; {{ date('Y') }} Sistem Informasi Perpustakaan. All rights reserved.
            </footer>
        </div>
    </div>

    @stack('scripts')
</body>
</html>
