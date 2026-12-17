<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">

<head>
    @include('partials.head')
</head>

<body class="min-h-screen bg-white dark:bg-zinc-800">

    {{-- SIDEBAR --}}
    <flux:sidebar sticky collapsible="mobile"
        class="border-e border-zinc-200 bg-zinc-50 dark:border-zinc-700 dark:bg-zinc-900">
        <flux:sidebar.header>
            <a href="{{ route('admin.dashboard') }}" wire:navigate
                class="flex flex-col items-start justify-center gap-1.5 px-2 py-1 w-full hover:opacity-80 transition">
                <img src="{{ asset('logo.png') }}" alt="Logo" class="w-28 h-auto object-contain" />
                <span class="text-sm font-bold text-zinc-800 dark:text-zinc-100 text-left leading-tight">
                    Sistem Peminjaman
                </span>
            </a>
            <flux:sidebar.collapse class="lg:hidden" />
        </flux:sidebar.header>

        <flux:sidebar.nav>
            {{-- DASHBOARD --}}
            <flux:sidebar.group :heading="__('Dashboard')" class="grid">
                <flux:sidebar.item icon="home" :href="route('admin.dashboard')"
                    :current="request()->routeIs('admin.dashboard')" wire:navigate>
                    Dashboard
                </flux:sidebar.item>
            </flux:sidebar.group>

            {{-- MASTER DATA --}}
            <flux:sidebar.group :heading="__('Master Data')" class="grid">
                <flux:sidebar.item icon="cube" :href="route('admin.alat')"
                    :current="request()->routeIs('admin.alat', 'admin.alat.*')" wire:navigate>
                    Alat
                </flux:sidebar.item>
                <flux:sidebar.item icon="beaker" :href="route('admin.bahan')"
                    :current="request()->routeIs('admin.bahan*')" wire:navigate>
                    Bahan
                </flux:sidebar.item>
                <flux:sidebar.item icon="tag" :href="route('admin.kategori')"
                    :current="request()->routeIs('admin.kategori*')" wire:navigate>
                    Kategori
                </flux:sidebar.item>
                <flux:sidebar.item icon="scale" :href="route('admin.satuan')"
                    :current="request()->routeIs('admin.satuan*')" wire:navigate>
                    Satuan
                </flux:sidebar.item>
                <flux:sidebar.item icon="adjustments-horizontal" :href="route('admin.ukuran')"
                    :current="request()->routeIs('admin.ukuran*')" wire:navigate>
                    Ukuran
                </flux:sidebar.item>
                <flux:sidebar.item icon="users" :href="route('admin.peminjam')"
                    :current="request()->routeIs('admin.peminjam*')" wire:navigate>
                    Peminjam
                </flux:sidebar.item>
                <flux:sidebar.item icon="book-open-text" :href="route('admin.praktikum')"
                    :current="request()->routeIs('admin.praktikum*')" wire:navigate>
                    Praktikum
                </flux:sidebar.item>
                <flux:sidebar.item icon="arrow-up-tray" :href="route('admin.import.index', ['tipe' => 'alat'])"
                    :current="request()->routeIs('admin.import*') && request('tipe') == 'alat'" wire:navigate>
                    Import Alat
                </flux:sidebar.item>
                <flux:sidebar.item icon="arrow-up-tray" :href="route('admin.import.index', ['tipe' => 'bahan'])"
                    :current="request()->routeIs('admin.import*') && request('tipe') == 'bahan'" wire:navigate>
                    Import Bahan
                </flux:sidebar.item>
            </flux:sidebar.group>

            {{-- TRANSAKSI --}}
            <flux:sidebar.group :heading="__('Transaksi')" class="grid">
                <flux:sidebar.item icon="inbox-arrow-down" :href="route('admin.pengajuan')"
                    :current="request()->routeIs('admin.pengajuan*')" wire:navigate>
                    Pengajuan Masuk
                </flux:sidebar.item>

                <flux:sidebar.item icon="exclamation-triangle" :href="route('admin.alat-rusak')"
                    :current="request()->routeIs('admin.alat-rusak*')" wire:navigate>
                    Alat Rusak
                </flux:sidebar.item>

                <flux:sidebar.item icon="document-duplicate" :href="route('admin.invoice.index')"
                    :current="request()->routeIs('admin.invoice*')" wire:navigate>
                    Kelola Invoice
                </flux:sidebar.item>

                <flux:sidebar.item icon="document-text" :href="route('admin.laporan.alat')"
                    :current="request()->routeIs('admin.laporan.alat')" wire:navigate>
                    Laporan Alat
                </flux:sidebar.item>

                <flux:sidebar.item icon="document-text" :href="route('admin.laporan.bahan')"
                    :current="request()->routeIs('admin.laporan.bahan')" wire:navigate>
                    Laporan Bahan
                </flux:sidebar.item>
            </flux:sidebar.group>
        </flux:sidebar.nav>

        <flux:spacer />

        {{-- FOOTER SIDEBAR (Info User & Dropdown Logout) --}}
        <div class="p-4 border-t border-zinc-200 dark:border-zinc-700" x-data="{ openLogout: false }">

            {{-- Tombol Profil --}}
            <button @click="openLogout = !openLogout"
                class="flex items-center gap-3 w-full p-2 rounded-lg hover:bg-zinc-200 dark:hover:bg-zinc-700/50 transition-colors">
                <div
                    class="w-8 h-8 rounded-full bg-blue-100 dark:bg-blue-900/30 flex items-center justify-center text-blue-600 dark:text-blue-400 font-bold text-xs shrink-0">
                    {{ substr(auth()->user()->name ?? 'A', 0, 1) }}
                </div>
                <div class="text-left overflow-hidden">
                    <div class="text-sm font-semibold text-zinc-800 dark:text-zinc-100 truncate">
                        {{ auth()->user()->name ?? 'Admin' }}
                    </div>
                    <div class="text-xs text-zinc-500 dark:text-zinc-400 truncate">
                        {{ auth()->user()->role ?? 'admin' }}
                    </div>
                </div>
            </button>

            {{-- Dropdown Logout --}}
            <div x-show="openLogout" x-transition.opacity @click.away="openLogout = false"
                class="mt-2 rounded-lg border border-zinc-200 dark:border-zinc-700 bg-white dark:bg-zinc-800 p-1 shadow-sm">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                        class="w-full text-left flex items-center gap-2 px-3 py-2 text-xs font-semibold text-red-600 dark:text-red-400 hover:bg-red-50 dark:hover:bg-red-900/30 rounded-md transition-colors">
                        <flux:icon name="arrow-right-start-on-rectangle" class="w-4 h-4" />
                        Logout
                    </button>
                </form>
            </div>
        </div>
    </flux:sidebar>

    {{-- MAIN CONTENT --}}
    <flux:main>
        {{-- Header mobile --}}
        <flux:header class="lg:hidden mb-4 border-b border-zinc-200 dark:border-zinc-700 pb-3">
            <flux:sidebar.toggle class="lg:hidden" icon="bars-3" inset="left" />
            <flux:spacer />
            <span class="text-xs font-semibold text-zinc-500 dark:text-zinc-400">Sistem Peminjaman</span>
        </flux:header>

        {{-- Konten --}}
        <div class="p-4 lg:p-6">
            {{ $slot }}
        </div>
    </flux:main>

    {{-- TOAST CONTAINER (Untuk Notifikasi Polling Pengajuan Baru) --}}
    <flux:toast.group>
        <flux:toast />
    </flux:toast.group>

    {{-- NOTIFIKASI SWEETALERT (Untuk Pengajuan Baru dari Polling) --}}
    <x-admin.notifications.toast />

    {{-- SCRIPT FLUX --}}
    @fluxScripts

    {{-- SWEETALERT UNTUK NOTIFIKASI SUKSES / ERROR DARI SESSION --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            @if (session('success'))
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil!',
                    text: @js(session('success')),
                    showConfirmButton: false,
                    timer: 2000,
                    timerProgressBar: true,
                    background: document.documentElement.classList.contains('dark') ? '#18181b' : '#ffffff',
                    color: document.documentElement.classList.contains('dark') ? '#f4f4f5' : '#18181b',
                });
            @endif

            @if (session('error'))
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal!',
                    text: @js(session('error')),
                    confirmButtonColor: '#d33',
                    background: document.documentElement.classList.contains('dark') ? '#18181b' : '#ffffff',
                    color: document.documentElement.classList.contains('dark') ? '#f4f4f5' : '#18181b',
                });
            @endif
        });
    </script>

</body>

</html>
