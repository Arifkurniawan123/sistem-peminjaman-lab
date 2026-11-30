<x-layouts::app.sidebar :title="$title">
    <flux:main>

        <div class="mb-6">
            <h1 class="text-lg font-semibold text-zinc-800 dark:text-zinc-100">{{ $title }}</h1>
            <p class="text-sm text-zinc-500 dark:text-zinc-400 mt-0.5">
                Tambah banyak bahan sekaligus. Klik "+ Tambah Baris" untuk menambah baris baru.
            </p>
        </div>

        @if ($errors->any())
            <div
                class="mb-6 px-6 py-4 rounded-lg bg-red-50 border border-red-200 dark:bg-red-900/20 dark:border-red-800">
                <p class="font-bold text-red-700 dark:text-red-400 mb-2">Ups! Ada yang salah:</p>
                <ul class="list-disc list-inside text-sm text-red-600 dark:text-red-400 space-y-1">
                    @foreach ($errors->all() as $error)
                        @if (!in_array($error, $displayedErrors ?? []))
                            <li>{{ $error }}</li>
                            @php $displayedErrors[] = $error; @endphp
                        @endif
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('admin.bahan.store') }}" x-data="{ submitting: false }" @submit="submitting = true">
            @csrf
            <div class="rounded-lg border border-zinc-200 dark:border-zinc-700 bg-white dark:bg-zinc-900 p-6"
                x-data="{ rows: [{}] }">

                {{-- HEADER KOLOM --}}
                <div class="flex gap-2 mb-3 text-xs font-medium text-zinc-600 dark:text-zinc-400">
                    <div style="width: 25%;">Nama Bahan <span class="text-red-500">*</span></div>
                    <div style="width: 15%;">Merk <span class="text-xs text-zinc-400">(opsional)</span></div>
                    <div style="width: 10%;">Sisa Bahan <span class="text-red-500">*</span></div>
                    <div style="width: 10%;">Jumlah Botol <span class="text-xs text-zinc-400">(opsional)</span></div>
                    <div style="width: 12%;">Isi/Botol <span class="text-xs text-zinc-400">(opsional)</span></div>
                    <div style="width: 12%;">Satuan <span class="text-red-500">*</span></div>
                    <div style="width: 16%;"></div>
                </div>

                {{-- BARIS --}}
                <template x-for="(row, index) in rows" :key="index">
                    <div class="flex gap-2 mb-3 items-center">
                        <div style="width: 25%;">
                            <input type="text" x-model="row.nama_bahan" :name="`items[${index}][nama_bahan]`"
                                placeholder="Masukkan Nama Bahan"
                                class="w-full border border-zinc-300 dark:border-zinc-600 dark:bg-zinc-800 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 dark:text-zinc-100">
                        </div>
                        <div style="width: 15%;">
                            <input type="text" x-model="row.merk" :name="`items[${index}][merk]`"
                                placeholder="Masukkan Merk"
                                class="w-full border border-zinc-300 dark:border-zinc-600 dark:bg-zinc-800 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 dark:text-zinc-100">
                        </div>
                        <div style="width: 10%;">
                            <input type="number" step="any" x-model="row.stok" :name="`items[${index}][stok]`" min="0"
                                placeholder="Stok Sisa"
                                class="w-full border border-zinc-300 dark:border-zinc-600 dark:bg-zinc-800 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 dark:text-zinc-100">
                        </div>
                        <div style="width: 10%;">
                            <input type="number" x-model="row.stok_botol" :name="`items[${index}][stok_botol]`"
                                min="0" placeholder="Jml Botol"
                                class="w-full border border-zinc-300 dark:border-zinc-600 dark:bg-zinc-800 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 dark:text-zinc-100">
                        </div>
                        <div style="width: 12%;">
                            <input type="number" step="any" x-model="row.isi_per_botol" :name="`items[${index}][isi_per_botol]`"
                                min="0" placeholder="Isi/Botol"
                                class="w-full border border-zinc-300 dark:border-zinc-600 dark:bg-zinc-800 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 dark:text-zinc-100">
                        </div>
                        <div style="width: 12%;">
                            <select x-model="row.satuan" :name="`items[${index}][satuan]`"
                                class="w-full border border-zinc-300 dark:border-zinc-600 dark:bg-zinc-800 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 dark:text-zinc-100">
                                <option value="">-- Pilih Satuan --</option>
                                @foreach ($satuans as $s)
                                    <option value="{{ $s }}">{{ $s }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div style="width: 16%;" class="flex justify-center">
                            <button type="button" @click="rows.splice(index, 1)" x-show="rows.length > 1"
                                class="text-red-500 hover:text-red-700 font-bold px-2">✕ Hapus</button>
                        </div>
                    </div>
                </template>

                {{-- TOMBOL TAMBAH BARIS --}}
                <button type="button" @click="rows.push({})"
                    class="mt-3 text-blue-600 hover:text-blue-800 dark:text-blue-400 text-sm font-medium flex items-center gap-1 border border-dashed border-blue-400 dark:border-blue-600 rounded-lg px-4 py-2 hover:bg-blue-50 dark:hover:bg-blue-900/20">
                    <span class="text-lg leading-none">+</span>
                    <span>Tambah Baris</span>
                </button>

            </div>

            <div class="mt-4 flex gap-2">
                <flux:button type="submit" variant="primary" icon="check" x-bind:disabled="submitting">
                    <span x-show="!submitting">Simpan Semua</span>
                    <span x-show="submitting" x-cloak>Menyimpan...</span>
                </flux:button>

                <flux:button :href="route('admin.bahan')" variant="ghost" wire:navigate>Batal</flux:button>
            </div>
        </form>

    </flux:main>
</x-layouts::app.sidebar>