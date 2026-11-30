<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
<head>
    @include('partials.head')
</head>
<body class="min-h-screen bg-zinc-50 dark:bg-zinc-950 flex flex-col antialiased">

    {{-- HEADER PUBLIK --}}
    <x-public.header />

    {{-- KONTEN UTAMA --}}
    <main class="flex-1 w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        {{ $slot }}
    </main>

    {{-- FOOTER --}}
    <footer class="border-t border-zinc-200 dark:border-zinc-800 py-6 mt-auto bg-white dark:bg-zinc-900">
        <div class="max-w-7xl mx-auto px-6 text-center text-xs text-zinc-500 dark:text-zinc-400">
            &copy; {{ date('Y') }} Sistem Peminjaman Laboratorium. All rights reserved.
        </div>
    </footer>

    @fluxScripts
</body>
</html>