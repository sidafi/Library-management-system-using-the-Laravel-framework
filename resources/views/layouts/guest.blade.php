<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }} | Login</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    
    {{-- TEMA PERPUSTAKAAN: LATAR BELAKANG BIRU GELAP --}}
    <body class="font-sans text-gray-900 antialiased bg-green-900">
        
        <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0">
            <div class="mt-8">
                <a href="/">
                    {{-- Logo dengan tema buku terbuka --}}
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="white" class="w-16 h-16">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 21.75l-4.243-4.243A5.25 5.25 0 014 12V6.75a2.25 2.25 0 012.25-2.25h1.5A2.25 2.25 0 0010 2.25h4a2.25 2.25 0 002.25 2.25h1.5A2.25 2.25 0 0120 6.75V12a5.25 5.25 0 01-4.243 4.243L12 21.75z" />
                    </svg>
                </a>
            </div>

            <div class="w-full sm:max-w-md mt-6 px-6 py-8 bg-white shadow-xl overflow-hidden sm:rounded-lg">
                {{ $slot }}
            </div>
        </div>
    </body>
</html>