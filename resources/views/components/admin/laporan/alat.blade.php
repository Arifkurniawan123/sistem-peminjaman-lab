<x-layouts::app.sidebar :title="$title">
    <flux:main>

        {{-- HEADER --}}
        <div class="mb-6">
            <h1 class="text-lg font-semibold text-zinc-800 dark:text-zinc-100">{{ $title }}</h1>
            <p class="text-sm text-zinc-500 dark:text-zinc-400 mt-0.5">
                Rekap jumlah alat yang dipinjam per praktikum beserta kondisinya.
            </p>
        </div>

        {{-- FILTER --}}
        <div class="rounded-lg border border-zinc-200 dark:border-zinc-700 bg-white dark:bg-zinc-900 p-4 mb-4 no-print">
            <form method="GET" action="{{ route('admin.laporan.alat') }}" class="flex flex-wrap items-end gap-3">
                <div class="flex-1 min-w-[200px]">
                    <label class="block text-sm font-medium text-zinc-700 dark:text-zinc-300 mb-1">Pilih Praktikum</label>
                    <select name="praktikum_id" onchange="this.form.submit()"
                            class="w-full border border-zinc-300 dark:border-zinc-600 dark:bg-zinc-800 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 dark:text-zinc-100">
                        @foreach($praktikums as $pr)
                            <option value="{{ $pr->id }}" @selected($praktikumId == $pr->id)>{{ $pr->nama }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="w-40">
                    <label class="block text-sm font-medium text-zinc-700 dark:text-zinc-300 mb-1">Bulan</label>
                    <select name="bulan" onchange="this.form.submit()"
                            class="w-full border border-zinc-300 dark:border-zinc-600 dark:bg-zinc-800 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 dark:text-zinc-100">
                        @for($i = 1; $i <= 12; $i++)
                            <option value="{{ sprintf('%02d', $i) }}" @selected($bulan == sprintf('%02d', $i))>
                                {{ date('F', mktime(0, 0, 0, $i, 1)) }}
                            </option>
                        @endfor
                    </select>
                </div>
                <div class="w-28">
                    <label class="block text-sm font-medium text-zinc-700 dark:text-zinc-300 mb-1">Tahun</label>
                    <input type="number" name="tahun" value="{{ $tahun }}" min="2020" max="2030" onchange="this.form.submit()"
                           class="w-full border border-zinc-300 dark:border-zinc-600 dark:bg-zinc-800 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 dark:text-zinc-100">
                </div>
                <flux:button :href="route('admin.laporan.alat.export', ['praktikum_id' => $praktikumId, 'bulan' => $bulan, 'tahun' => $tahun])" 
                             icon="arrow-down-tray" variant="primary">
                    Export Excel
                </flux:button>
            </form>
        </div>

        {{-- KONTEN LAPORAN --}}
        @if(!$praktikum)
            <div class="rounded-lg border border-zinc-200 dark:border-zinc-700 bg-white dark:bg-zinc-900 p-8 text-center text-zinc-400">
                Belum ada praktikum.
            </div>
        @else
            <div class="rounded-lg border border-zinc-200 dark:border-zinc-700 bg-white dark:bg-zinc-900 overflow-hidden print-area">
                
                {{-- HEADER LAPORAN --}}
                <div class="px-6 py-4 border-b border-zinc-200 dark:border-zinc-700 bg-zinc-50 dark:bg-zinc-900/50">
                    <h2 class="font-semibold text-zinc-800 dark:text-zinc-100 print:text-black">Laporan Peminjaman Alat</h2>
                    <p class="text-sm text-zinc-600 dark:text-zinc-400 mt-1 print:text-black">
                        Praktikum: <b>{{ $praktikum->nama }}</b> | Periode: {{ date('F', mktime(0, 0, 0, $bulan, 1)) }} {{ $tahun }}
                    </p>
                </div>

                {{-- TABEL --}}
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead class="bg-zinc-50 dark:bg-zinc-900/50">
                            <tr class="border-b border-zinc-200 dark:border-zinc-700">
                                <th class="px-4 py-3 text-left font-medium text-zinc-600 dark:text-zinc-400 w-12">No</th>
                                <th class="px-4 py-3 text-left font-medium text-zinc-600 dark:text-zinc-400">Peminjam</th>
                                <th class="px-4 py-3 text-left font-medium text-zinc-600 dark:text-zinc-400">Nama Alat</th>
                                <th class="px-4 py-3 text-left font-medium text-zinc-600 dark:text-zinc-400">Kategori</th>
                                <th class="px-4 py-3 text-center font-medium text-zinc-600 dark:text-zinc-400">Ukuran</th>
                                <th class="px-4 py-3 text-center font-medium text-zinc-600 dark:text-zinc-400">Satuan</th>
                                <th class="px-4 py-3 text-center font-medium text-zinc-600 dark:text-zinc-400">Jumlah Dipinjam</th>
                                <th class="px-4 py-3 text-center font-medium text-zinc-600 dark:text-zinc-400">Kondisi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($items as $i => $item)
                                <tr class="border-b border-zinc-100 dark:border-zinc-700/50">
                                    <td class="px-4 py-3 text-zinc-500">{{ $i + 1 }}</td>
                                    <td class="px-4 py-3 text-zinc-800 dark:text-zinc-100 font-medium">{{ $item['peminjam'] }}</td>
                                    <td class="px-4 py-3 text-zinc-800 dark:text-zinc-100 font-medium">{{ $item['nama_alat'] }}</td>
                                    <td class="px-4 py-3 text-zinc-600 dark:text-zinc-400">{{ $item['kategori'] }}</td>
                                    <td class="px-4 py-3 text-center text-zinc-600 dark:text-zinc-400">{{ $item['ukuran'] }}</td>
                                    <td class="px-4 py-3 text-center text-zinc-600 dark:text-zinc-400">{{ $item['satuan'] }}</td>
                                    <td class="px-4 py-3 text-center font-bold text-blue-600 dark:text-blue-400">{{ $item['jumlah'] }} unit</td>
                                    <td class="px-4 py-3 text-center">
                                        <span class="inline-flex px-2 py-0.5 rounded text-xs font-medium
                                            {{ strtolower($item['kondisi']) == 'baik' ? 'bg-green-100 text-green-700' : 
                                               (strtolower($item['kondisi']) == 'sedang dipinjam' ? 'bg-blue-100 text-blue-700' : 'bg-red-100 text-red-700') }}">
                                            {{ ucfirst($item['kondisi']) }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="px-4 py-12 text-center text-zinc-400">
                                        Belum ada peminjaman alat untuk praktikum ini pada periode tersebut.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- TANDA TANGAN (OTOMATIS) --}}
                <div class="px-6 py-8 mt-4">
                    <div class="flex justify-end">
                        <div class="text-center w-64">
                            <p class="text-sm text-zinc-600 dark:text-zinc-400 mb-1">
                                {{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}
                            </p>
                            <p class="text-sm text-zinc-600 dark:text-zinc-400">Admin Laboratorium,</p>
                            
                            <div class="h-20 my-2 flex items-center justify-center">
                                <span class="text-xs text-zinc-400 italic">(Tanda Tangan)</span>
                            </div>
                            
                            <p class="text-sm font-semibold text-zinc-800 dark:text-zinc-100 border-t border-zinc-400 dark:border-zinc-600 pt-1">
                                {{ auth()->user()->name }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    </flux:main>
</x-layouts::app.sidebar>