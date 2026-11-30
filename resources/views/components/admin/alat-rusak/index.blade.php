<x-layouts::app.sidebar :title="$title">
    <flux:main>

        {{-- HEADER --}}
        <div class="mb-6">
            <h1 class="text-lg font-semibold text-zinc-800 dark:text-zinc-100">{{ $title }}</h1>
            <p class="text-sm text-zinc-500 dark:text-zinc-400 mt-0.5">
                Daftar alat yang dikembalikan dalam kondisi rusak. Setelah peminjam mengganti, tandai "Sudah Diganti"
                supaya alat masuk kembali ke stok.
            </p>
        </div>

        {{-- NOTIFIKASI --}}
        @if (session('success'))
            <div class="mb-4 p-4 rounded-lg bg-green-50 text-green-700 border border-green-200 dark:bg-green-900/30 dark:text-green-400 dark:border-green-800 text-sm">
                {{ session('success') }}
            </div>
        @endif
        @if (session('error'))
            <div class="mb-4 p-4 rounded-lg bg-red-50 text-red-700 border border-red-200 dark:bg-red-900/30 dark:text-red-400 dark:border-red-800 text-sm">
                {{ session('error') }}
            </div>
        @endif
        @if ($errors->any())
            <div class="mb-4 p-4 rounded-lg bg-red-50 text-red-700 border border-red-200 dark:bg-red-900/30 dark:text-red-400 dark:border-red-800 text-sm">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        {{-- RINGKASAN --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-6">
            <div class="rounded-lg border border-zinc-200 dark:border-zinc-700 bg-white dark:bg-zinc-900 p-5">
                <div class="text-2xl font-bold text-red-600 dark:text-red-400">{{ $ringkasan['belum'] }}</div>
                <div class="text-sm text-zinc-500">Unit rusak belum diganti</div>
            </div>
            <div class="rounded-lg border border-zinc-200 dark:border-zinc-700 bg-white dark:bg-zinc-900 p-5">
                <div class="text-2xl font-bold text-green-600 dark:text-green-400">{{ $ringkasan['diganti'] }}</div>
                <div class="text-sm text-zinc-500">Unit sudah diganti</div>
            </div>
        </div>

        {{-- FILTER + CARI --}}
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-4">
            <div class="flex gap-1">
                @foreach (['belum' => 'Belum Diganti', 'sudah' => 'Sudah Diganti', 'semua' => 'Semua'] as $key => $label)
                    <a href="{{ route('admin.alat-rusak', ['filter' => $key, 'search' => $search]) }}"
                        class="px-3 py-1.5 rounded-lg text-sm font-medium border
                            {{ $filter === $key
                                ? 'bg-blue-600 text-white border-blue-600'
                                : 'bg-white dark:bg-zinc-900 text-zinc-600 dark:text-zinc-300 border-zinc-300 dark:border-zinc-600 hover:bg-zinc-50 dark:hover:bg-zinc-800' }}">
                        {{ $label }}
                    </a>
                @endforeach
            </div>

            <form method="GET" action="{{ route('admin.alat-rusak') }}" class="flex gap-2">
                <input type="hidden" name="filter" value="{{ $filter }}">
                <input type="text" name="search" value="{{ $search }}" placeholder="Cari peminjam, alat, atau kode invoice..."
                    class="w-full sm:w-72 border border-zinc-300 dark:border-zinc-600 dark:bg-zinc-800 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 dark:text-zinc-100">
                <flux:button type="submit" variant="primary" icon="magnifying-glass">Cari</flux:button>
            </form>
        </div>

        {{-- TABEL --}}
        <div class="rounded-lg border border-zinc-200 dark:border-zinc-700 bg-white dark:bg-zinc-900 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-zinc-50 dark:bg-zinc-900/50">
                        <tr class="border-b border-zinc-200 dark:border-zinc-700">
                            <th class="px-4 py-3 text-left font-medium text-zinc-600 dark:text-zinc-400">No</th>
                            <th class="px-4 py-3 text-left font-medium text-zinc-600 dark:text-zinc-400">Peminjam (yang merusak)</th>
                            <th class="px-4 py-3 text-left font-medium text-zinc-600 dark:text-zinc-400">Alat</th>
                            <th class="px-4 py-3 text-left font-medium text-zinc-600 dark:text-zinc-400">Transaksi</th>
                            <th class="px-4 py-3 text-center font-medium text-zinc-600 dark:text-zinc-400">Rusak</th>
                            <th class="px-4 py-3 text-center font-medium text-zinc-600 dark:text-zinc-400">Diganti</th>
                            <th class="px-4 py-3 text-center font-medium text-zinc-600 dark:text-zinc-400">Status</th>
                            <th class="px-4 py-3 text-center font-medium text-zinc-600 dark:text-zinc-400">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($items as $i => $p)
                            @php $belum = $p->jumlahBelumDiganti(); @endphp
                            <tr class="border-b border-zinc-100 dark:border-zinc-700/50 hover:bg-zinc-50 dark:hover:bg-zinc-800/50 align-top">
                                <td class="px-4 py-3 text-zinc-500">{{ $items->firstItem() + $i }}</td>

                                <td class="px-4 py-3">
                                    <div class="font-medium text-zinc-800 dark:text-zinc-100">{{ $p->peminjam->nama ?? '-' }}</div>
                                    <div class="text-xs text-zinc-500">
                                        {{ $p->peminjam->identitas ?? '' }}
                                        @if (!empty($p->peminjam?->prodi_instansi))
                                            · {{ $p->peminjam->prodi_instansi }}
                                        @endif
                                    </div>
                                    @if (!empty($p->peminjam?->no_hp))
                                        <div class="text-xs text-zinc-400">{{ $p->peminjam->no_hp }}</div>
                                    @endif
                                </td>

                                <td class="px-4 py-3">
                                    <div class="font-medium text-zinc-800 dark:text-zinc-100">{{ $p->alat->nama_alat ?? '-' }}</div>
                                    @if ($p->alat?->ukuran)
                                        <div class="text-xs text-zinc-500">{{ $p->alat->ukuran->nama }}</div>
                                    @endif
                                </td>

                                <td class="px-4 py-3">
                                    <div class="font-mono text-xs text-zinc-700 dark:text-zinc-300">{{ $p->invoice->kode_invoice ?? '-' }}</div>
                                    <div class="text-xs text-zinc-500">{{ $p->praktikum->nama ?? '-' }}</div>
                                    <div class="text-xs text-zinc-400">{{ $p->tanggal_pinjam?->format('d M Y') }}</div>
                                    @if ($p->keterangan)
                                        <div class="mt-1 text-xs text-zinc-500 italic whitespace-pre-line">{{ $p->keterangan }}</div>
                                    @endif
                                </td>

                                <td class="px-4 py-3 text-center font-semibold text-red-600 dark:text-red-400">{{ $p->jumlah_rusak }}</td>
                                <td class="px-4 py-3 text-center font-semibold text-green-600 dark:text-green-400">{{ $p->jumlah_diganti }}</td>

                                <td class="px-4 py-3 text-center">
                                    @if ($belum === 0)
                                        <span class="inline-flex px-2 py-0.5 rounded text-xs font-semibold bg-green-100 text-green-700 dark:bg-green-900/30 dark:text-green-400">Sudah diganti</span>
                                    @elseif ($p->jumlah_diganti > 0)
                                        <span class="inline-flex px-2 py-0.5 rounded text-xs font-semibold bg-orange-100 text-orange-700 dark:bg-orange-900/30 dark:text-orange-400">Sebagian (sisa {{ $belum }})</span>
                                    @else
                                        <span class="inline-flex px-2 py-0.5 rounded text-xs font-semibold bg-red-100 text-red-700 dark:bg-red-900/30 dark:text-red-400">Belum diganti</span>
                                    @endif
                                </td>

                                <td class="px-4 py-3">
                                    @if ($belum > 0)
                                        <form method="POST" action="{{ route('admin.alat-rusak.ganti', $p->id) }}"
                                            onsubmit="return confirm('Tandai alat ini sudah diganti? Alat akan masuk kembali ke stok.');"
                                            class="flex flex-col gap-1 items-center">
                                            @csrf
                                            <div class="flex items-center gap-1">
                                                <input type="number" name="jumlah_diganti" value="{{ $belum }}" min="1" max="{{ $belum }}"
                                                    title="Jumlah yang diganti (maks. {{ $belum }})"
                                                    class="w-14 border border-zinc-300 dark:border-zinc-600 dark:bg-zinc-800 rounded-lg px-2 py-1 text-xs focus:outline-none focus:ring-2 focus:ring-green-500 dark:text-zinc-100">
                                                <button type="submit"
                                                    class="inline-flex items-center px-2 py-1 rounded-lg bg-green-600 hover:bg-green-700 text-white text-xs font-medium">
                                                    Sudah Diganti
                                                </button>
                                            </div>
                                            <input type="text" name="catatan" maxlength="255" placeholder="Catatan (opsional)"
                                                class="w-full border border-zinc-300 dark:border-zinc-600 dark:bg-zinc-800 rounded-lg px-2 py-1 text-xs focus:outline-none focus:ring-2 focus:ring-green-500 dark:text-zinc-100">
                                        </form>
                                    @else
                                        <div class="text-center text-xs text-zinc-400">—</div>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="px-4 py-12 text-center text-zinc-400">
                                    Tidak ada data alat rusak{{ $filter === 'belum' ? ' yang belum diganti' : '' }}.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- FOOTER TABEL & PAGINATION --}}
            <div class="px-4 py-3 border-t border-zinc-200 dark:border-zinc-700 flex flex-col sm:flex-row justify-between items-center gap-4">
                <div class="text-xs text-zinc-500 dark:text-zinc-400">
                    Menampilkan {{ $items->firstItem() ?? 0 }} - {{ $items->lastItem() ?? 0 }} dari {{ $items->total() }} data
                </div>
                <div class="[&_p]:hidden [&_div.hidden]:flex">
                    {{ $items->links() }}
                </div>
            </div>
        </div>

    </flux:main>
</x-layouts::app.sidebar>