<x-layouts::app.sidebar :title="$title">
    <flux:main>

        {{-- HEADER --}}
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6">
            <div>
                <h1 class="text-lg font-semibold text-zinc-800 dark:text-zinc-100">{{ $title }}</h1>
                <p class="text-sm text-zinc-500 dark:text-zinc-400 mt-0.5">
                    Unggah file Excel untuk menambahkan atau memperbarui data {{ $tipe }} secara massal.
                </p>
            </div>

            <div class="flex items-center gap-2">
                <flux:button :href="route('admin.import.template', $tipe)" variant="ghost" icon="arrow-down-tray">
                    Download Template
                </flux:button>
            </div>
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

        @if (!$preview)
            {{-- KONDISI 1: FORM UPLOAD --}}
            <div class="rounded-lg border border-zinc-200 dark:border-zinc-700 bg-white dark:bg-zinc-900 p-6 max-w-2xl">
                <form action="{{ route('admin.import.preview', $tipe) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                    @csrf
                    
                    <div>
                        <label class="block text-sm font-medium text-zinc-700 dark:text-zinc-300 mb-2">Pilih File Excel</label>
                        <input type="file" name="file" accept=".xlsx, .xls, .csv" required
                            class="block w-full text-sm text-zinc-500 dark:text-zinc-400
                            file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0
                            file:text-sm file:font-semibold file:bg-zinc-100 file:text-zinc-700
                            hover:file:bg-zinc-200 dark:file:bg-zinc-800 dark:file:text-zinc-300 
                            border border-zinc-200 dark:border-zinc-700 rounded-md bg-zinc-50 dark:bg-zinc-900/50">
                        <p class="mt-2 text-xs text-zinc-500">Format: .xlsx, .xls, .csv (Maks. 5MB)</p>
                        @error('file') <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-zinc-700 dark:text-zinc-300 mb-3">Mode Import</label>
                        <div class="space-y-3">
                            <label class="flex items-start gap-3 cursor-pointer">
                                <input type="radio" name="mode" value="insert" checked class="mt-1 text-blue-600 focus:ring-blue-500 border-zinc-300">
                                <div>
                                    <span class="block text-sm font-medium text-zinc-800 dark:text-zinc-200">Tambah Baru</span>
                                    <span class="block text-xs text-zinc-500">Data yang namanya sudah ada akan dianggap duplikat/ganda.</span>
                                </div>
                            </label>
                            <label class="flex items-start gap-3 cursor-pointer">
                                <input type="radio" name="mode" value="upsert" class="mt-1 text-blue-600 focus:ring-blue-500 border-zinc-300">
                                <div>
                                    <span class="block text-sm font-medium text-zinc-800 dark:text-zinc-200">Upsert (Perbarui / Tambah)</span>
                                    <span class="block text-xs text-zinc-500">Perbarui stok jika nama sudah ada, atau tambah data baru jika belum terdaftar.</span>
                                </div>
                            </label>
                        </div>
                    </div>

                    <div class="pt-4 border-t border-zinc-200 dark:border-zinc-700 flex justify-end">
                        <flux:button type="submit" variant="primary">Upload & Validasi</flux:button>
                    </div>
                </form>
            </div>

        @else
            {{-- KONDISI 2: PREVIEW DATA --}}
            <div class="space-y-6">
                
                {{-- Ringkasan --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="rounded-lg border border-zinc-200 dark:border-zinc-700 bg-white dark:bg-zinc-900 p-5 flex items-center gap-4">
                        <div class="w-12 h-12 rounded-full bg-green-100 dark:bg-green-900/30 flex items-center justify-center text-green-600 dark:text-green-400 shrink-0">
                            <flux:icon name="check" class="w-6 h-6" />
                        </div>
                        <div>
                            <div class="text-2xl font-bold text-zinc-800 dark:text-zinc-100">{{ count($preview['rows']) }}</div>
                            <div class="text-sm text-zinc-500">Baris Valid (Siap Diimport)</div>
                        </div>
                    </div>

                    <div class="rounded-lg border border-zinc-200 dark:border-zinc-700 bg-white dark:bg-zinc-900 p-5 flex items-center gap-4">
                        <div class="w-12 h-12 rounded-full bg-red-100 dark:bg-red-900/30 flex items-center justify-center text-red-600 dark:text-red-400 shrink-0">
                            <flux:icon name="exclamation-triangle" class="w-6 h-6" />
                        </div>
                        <div>
                            <div class="text-2xl font-bold text-zinc-800 dark:text-zinc-100">{{ count($preview['errors']) }}</div>
                            <div class="text-sm text-zinc-500">Baris Error</div>
                        </div>
                    </div>
                </div>

                {{-- Daftar Error --}}
                @if (count($preview['errors']) > 0)
                    <div class="rounded-lg border border-red-200 dark:border-red-900/50 bg-red-50 dark:bg-red-900/10 p-5">
                        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
                            <div>
                                <h3 class="text-sm font-semibold text-red-800 dark:text-red-400">Terdapat Kesalahan Validasi</h3>
                                <ul class="mt-2 text-sm text-red-700 dark:text-red-300 list-disc list-inside space-y-1">
                                    @foreach (array_slice($preview['errors'], 0, 5) as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                    @if (count($preview['errors']) > 5)
                                        <li>... dan {{ count($preview['errors']) - 5 }} error lainnya.</li>
                                    @endif
                                </ul>
                            </div>
                            <flux:button size="sm" icon="arrow-down-tray" :href="route('admin.import.errorReport', $tipe)" variant="danger" class="shrink-0">
                                Download Error
                            </flux:button>
                        </div>
                    </div>
                @endif

                {{-- Tabel Preview --}}
                @if (count($preview['rows']) > 0)
                    <div class="rounded-lg border border-zinc-200 dark:border-zinc-700 bg-white dark:bg-zinc-900 overflow-hidden">
                        <div class="overflow-x-auto">
                            <table class="w-full text-sm">
                                <thead class="bg-zinc-50 dark:bg-zinc-900/50">
                                    <tr class="border-b border-zinc-200 dark:border-zinc-700">
                                        <th class="px-4 py-3 text-left font-medium text-zinc-600 dark:text-zinc-400" style="width: 5%;">No</th>
                                        @if ($tipe === 'alat')
                                            <th class="px-4 py-3 text-left font-medium text-zinc-600 dark:text-zinc-400" style="width: 20%;">Nama Alat</th>
                                            <th class="px-4 py-3 text-left font-medium text-zinc-600 dark:text-zinc-400" style="width: 15%;">Kategori</th>
                                            <th class="px-4 py-3 text-center font-medium text-zinc-600 dark:text-zinc-400" style="width: 15%;">Ukuran</th>
                                            <th class="px-4 py-3 text-center font-medium text-zinc-600 dark:text-zinc-400" style="width: 15%;">Satuan</th>
                                            <th class="px-4 py-3 text-center font-medium text-zinc-600 dark:text-zinc-400" style="width: 15%;">Stok</th>
                                        @else
                                            <th class="px-4 py-3 text-left font-medium text-zinc-600 dark:text-zinc-400" style="width: 20%;">Nama Bahan</th>
                                            <th class="px-4 py-3 text-left font-medium text-zinc-600 dark:text-zinc-400" style="width: 15%;">Merk</th>
                                            <th class="px-4 py-3 text-center font-medium text-zinc-600 dark:text-zinc-400" style="width: 10%;">Satuan</th>
                                            <th class="px-4 py-3 text-center font-medium text-zinc-600 dark:text-zinc-400" style="width: 12%;">Sisa (Loose)</th>
                                            <th class="px-4 py-3 text-center font-medium text-zinc-600 dark:text-zinc-400" style="width: 12%;">Botol</th>
                                            <th class="px-4 py-3 text-center font-medium text-zinc-600 dark:text-zinc-400" style="width: 12%;">Isi/Botol</th>
                                            <th class="px-4 py-3 text-center font-medium text-zinc-600 dark:text-zinc-400" style="width: 14%;">Total Stok</th>
                                        @endif
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach (array_slice($preview['rows'], 0, 50) as $index => $row)
                                        <tr class="border-b border-zinc-100 dark:border-zinc-700/50 hover:bg-zinc-50 dark:hover:bg-zinc-800/50">
                                            <td class="px-4 py-3 text-zinc-500">{{ $index + 1 }}</td>
                                            @if ($tipe === 'alat')
                                                <td class="px-4 py-3 font-medium text-zinc-800 dark:text-zinc-100">{{ $row['nama_alat'] }}</td>
                                                <td class="px-4 py-3 text-zinc-600 dark:text-zinc-400">{{ $row['kategori'] ?? '-' }}</td>
                                                <td class="px-4 py-3 text-center text-zinc-600 dark:text-zinc-400">{{ $row['ukuran'] ?? '-' }}</td>
                                                <td class="px-4 py-3 text-center text-zinc-600 dark:text-zinc-400">{{ $row['satuan'] }}</td>
                                                <td class="px-4 py-3 text-center font-semibold text-zinc-800 dark:text-zinc-200">{{ floatval($row['stok']) }}</td>
                                            @else
                                                <td class="px-4 py-3 font-medium text-zinc-800 dark:text-zinc-100">{{ $row['nama_bahan'] }}</td>
                                                <td class="px-4 py-3 text-zinc-600 dark:text-zinc-400">{{ $row['merk'] ?? '-' }}</td>
                                                <td class="px-4 py-3 text-center text-zinc-600 dark:text-zinc-400">{{ $row['satuan'] }}</td>
                                                <td class="px-4 py-3 text-center text-zinc-600 dark:text-zinc-400">{{ floatval($row['stok']) }}</td>
                                                <td class="px-4 py-3 text-center text-zinc-600 dark:text-zinc-400">{{ floatval($row['stok_botol']) }}</td>
                                                <td class="px-4 py-3 text-center text-zinc-600 dark:text-zinc-400">{{ floatval($row['isi_per_botol']) }}</td>
                                                <td class="px-4 py-3 text-center font-semibold text-zinc-800 dark:text-zinc-200">
                                                    {{ floatval(($row['stok_botol'] * $row['isi_per_botol']) + $row['stok']) }}
                                                </td>
                                            @endif
                                        </tr>
                                    @endforeach
                                    
                                    @if (count($preview['rows']) > 50)
                                        <tr class="bg-zinc-50 dark:bg-zinc-800/50">
                                            <td colspan="{{ $tipe === 'alat' ? 6 : 8 }}" class="px-4 py-3 text-center text-xs text-zinc-500 italic">
                                                Menampilkan 50 baris pertama. Total ada {{ count($preview['rows']) }} baris valid.
                                            </td>
                                        </tr>
                                    @endif
                                </tbody>
                            </table>
                        </div>
                        
                        <div class="px-4 py-3 border-t border-zinc-200 dark:border-zinc-700 text-xs text-zinc-500 dark:text-zinc-400">
                            Total {{ count($preview['rows']) }} baris siap diimport.
                        </div>
                    </div>
                @endif

                {{-- Tombol Aksi --}}
                <div class="flex justify-end gap-3 pt-2">
                    <form action="{{ route('admin.import.cancel', $tipe) }}" method="POST">
                        @csrf
                        <flux:button type="submit" variant="ghost">Batalkan</flux:button>
                    </form>
                    
                    @if (count($preview['rows']) > 0)
                        <form action="{{ route('admin.import.store', $tipe) }}" method="POST">
                            @csrf
                            <flux:button type="submit" variant="primary" icon="check">
                                Import Sekarang ({{ $preview['mode'] === 'upsert' ? 'Upsert' : 'Tambah Baru' }})
                            </flux:button>
                        </form>
                    @endif
                </div>
            </div>
        @endif

    </flux:main>
</x-layouts::app.sidebar>