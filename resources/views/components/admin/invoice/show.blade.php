<x-layouts::app.sidebar :title="$title">
    <flux:main>
        
        {{-- HEADER --}}
        <div class="mb-6">
            <a href="{{ route('admin.invoice.index') }}" class="text-sm text-blue-600 hover:underline flex items-center gap-1">
                <flux:icon name="arrow-left" class="w-4 h-4" /> Kembali ke Daftar Invoice
            </a>
            <h1 class="text-lg font-semibold text-zinc-800 dark:text-zinc-100 mt-2">{{ $title }}</h1>
            <p class="text-sm text-zinc-500 dark:text-zinc-400 mt-0.5">Kode Invoice: <b class="font-mono text-zinc-800 dark:text-zinc-100">{{ $invoice->kode_invoice }}</b></p>
        </div>

        {{-- DETAIL PEMINJAM --}}
        <div class="mb-6 rounded-lg border border-zinc-200 dark:border-zinc-700 bg-white dark:bg-zinc-900 p-5 shadow-sm">
            <h2 class="font-semibold text-zinc-800 dark:text-zinc-100 mb-3 border-b border-zinc-200 dark:border-zinc-700 pb-2">Detail Peminjam</h2>
            <div class="grid grid-cols-2 md:grid-cols-3 gap-4 text-sm">
                <div><span class="block text-zinc-500 text-xs">Nama</span><span class="font-medium text-zinc-800 dark:text-zinc-100">{{ $invoice->peminjam->nama }}</span></div>
                <div><span class="block text-zinc-500 text-xs">Praktikum</span><span class="font-medium text-zinc-800 dark:text-zinc-100">{{ $invoice->praktikum->nama ?? '-' }}</span></div>
                <div><span class="block text-zinc-500 text-xs">Status</span><span class="font-bold uppercase text-blue-600">{{ $invoice->status }}</span></div>
            </div>
        </div>

        {{-- TABEL ALAT --}}
        @if($invoice->peminjamanAlat->count() > 0)
            <div class="mb-6 rounded-lg border border-zinc-200 dark:border-zinc-700 bg-white dark:bg-zinc-900 overflow-hidden shadow-sm">
                <div class="p-4 border-b border-zinc-200 dark:border-zinc-700 bg-zinc-50 dark:bg-zinc-900/50">
                    <h2 class="font-semibold text-zinc-800 dark:text-zinc-100">Alat yang Dipinjam</h2>
                </div>
                <table class="w-full text-sm">
                    <thead>
                        <tr class="border-b border-zinc-200 dark:border-zinc-700 text-left">
                            <th class="px-4 py-3 font-medium text-zinc-600 dark:text-zinc-400">Nama Alat</th>
                            <th class="px-4 py-3 font-medium text-zinc-600 dark:text-zinc-400 text-center">Jumlah</th>
                            <th class="px-4 py-3 font-medium text-zinc-600 dark:text-zinc-400 text-center">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($invoice->peminjamanAlat as $item)
                            <tr class="border-b border-zinc-100 dark:border-zinc-700/50 last:border-0">
                                <td class="px-4 py-3 text-zinc-800 dark:text-zinc-100">{{ $item->alat->nama_alat ?? '-' }}</td>
                                <td class="px-4 py-3 text-center font-medium">{{ $item->jumlah }}</td>
                                <td class="px-4 py-3 text-center">
                                    <span class="px-2 py-0.5 rounded text-xs font-semibold uppercase
                                        {{ $item->status === 'menunggu' ? 'bg-yellow-100 text-yellow-700' : '' }}
                                        {{ $item->status === 'dipinjam' ? 'bg-blue-100 text-blue-700' : '' }}
                                        {{ $item->status === 'dikembalikan' ? 'bg-green-100 text-green-700' : '' }}
                                        {{ $item->status === 'ditolak' ? 'bg-red-100 text-red-700' : '' }}">
                                        {{ $item->status }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif

        {{-- TABEL BAHAN --}}
        @if($invoice->pemakaianBahan->count() > 0)
            <div class="mb-6 rounded-lg border border-zinc-200 dark:border-zinc-700 bg-white dark:bg-zinc-900 overflow-hidden shadow-sm">
                <div class="p-4 border-b border-zinc-200 dark:border-zinc-700 bg-zinc-50 dark:bg-zinc-900/50">
                    <h2 class="font-semibold text-zinc-800 dark:text-zinc-100">Bahan yang Dipakai</h2>
                </div>
                <table class="w-full text-sm">
                    <thead>
                        <tr class="border-b border-zinc-200 dark:border-zinc-700 text-left">
                            <th class="px-4 py-3 font-medium text-zinc-600 dark:text-zinc-400">Nama Bahan</th>
                            <th class="px-4 py-3 font-medium text-zinc-600 dark:text-zinc-400 text-center">Jumlah</th>
                            <th class="px-4 py-3 font-medium text-zinc-600 dark:text-zinc-400 text-center">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($invoice->pemakaianBahan as $item)
                            <tr class="border-b border-zinc-100 dark:border-zinc-700/50 last:border-0">
                                <td class="px-4 py-3 text-zinc-800 dark:text-zinc-100">{{ $item->bahan->nama_bahan ?? '-' }}</td>
                                <td class="px-4 py-3 text-center font-medium">{{ $item->jumlah }} {{ $item->bahan->satuan }}</td>
                                <td class="px-4 py-3 text-center">
                                    <span class="px-2 py-0.5 rounded text-xs font-semibold uppercase
                                        {{ $item->status === 'menunggu' ? 'bg-yellow-100 text-yellow-700' : '' }}
                                        {{ $item->status === 'diserahkan' ? 'bg-blue-100 text-blue-700' : '' }}
                                        {{ $item->status === 'ditolak' ? 'bg-red-100 text-red-700' : '' }}">
                                        {{ $item->status }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif

        {{-- PESAN JIKA MASIH MENUNGGU --}}
        @if($invoice->status === 'menunggu')
            <div class="rounded-lg border border-blue-200 bg-blue-50 dark:border-blue-800 dark:bg-blue-900/20 p-5 text-center shadow-sm">
                <p class="text-sm text-blue-800 dark:text-blue-300 mb-2">
                    Pengajuan ini belum diproses. Silakan proses di halaman <b>Pengajuan Masuk</b>.
                </p>
                <flux:button :href="route('admin.pengajuan', ['search' => $invoice->kode_invoice])" variant="primary" icon="arrow-right">
                    Ke Halaman Pengajuan
                </flux:button>
            </div>
        @endif

    </flux:main>
</x-layouts::app.sidebar>