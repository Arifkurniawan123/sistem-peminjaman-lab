<header class="w-full border-b border-zinc-200 dark:border-zinc-800 bg-white dark:bg-zinc-900">
    <div class="max-w-7xl mx-auto flex h-16 items-center justify-between px-4 sm:px-6 lg:px-8">

        {{-- BRAND (TANPA LOGO) --}}
        <a href="{{ route('peminjam.form') }}" class="flex flex-col">
            <span class="text-lg font-bold text-zinc-900 dark:text-white">
                Lab<span class="text-blue-600">Peminjaman</span>
            </span>
            <span class="text-[10px] text-zinc-500 dark:text-zinc-400 -mt-0.5">
                Sistem Informasi Laboratorium
            </span>
        </a>

        {{-- MENU NAVIGASI (SELALU MUNCUL) --}}
        <nav class="flex items-center gap-4 md:gap-8 text-sm font-medium text-zinc-600 dark:text-zinc-300">
            <a href="{{ route('peminjam.form') }}"
               class="hover:text-blue-600 transition-colors {{ request()->routeIs('peminjam.form') ? 'text-blue-600 font-bold' : '' }}">
                Form Peminjaman
            </a>
            <a href="{{ route('peminjam.cek-order') }}"
               class="hover:text-blue-600 transition-colors {{ request()->routeIs('peminjam.cek-order') ? 'text-blue-600 font-bold' : '' }}">
                Cek Status
            </a>
        </nav>

        {{-- TOMBOL LOGIN ADMIN --}}
        <a href="{{ route('login') }}"
           class="inline-flex items-center justify-center rounded-md border border-zinc-300 dark:border-zinc-700 bg-white dark:bg-zinc-800 px-4 py-2 text-sm font-medium text-zinc-700 dark:text-zinc-200 shadow-sm hover:bg-zinc-100 dark:hover:bg-zinc-700 transition-colors">
            Login Admin
        </a>
    </div>
</header>