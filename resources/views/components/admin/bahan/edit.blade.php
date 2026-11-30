<x-layouts::app.sidebar :title="$title">
    <flux:main>

        <div class="mb-6">
            <h1 class="text-lg font-semibold text-zinc-800 dark:text-zinc-100">{{ $title }}</h1>
            <p class="text-sm text-zinc-500 dark:text-zinc-400 mt-0.5">
                Ubah data bahan: <span class="font-medium">{{ $bahan->nama_bahan }}</span>
            </p>
        </div>

        <div class="rounded-lg border border-zinc-200 dark:border-zinc-700 bg-white dark:bg-zinc-900 p-6 max-w-3xl">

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


            <form method="POST" action="{{ route('admin.bahan.update', $bahan->id) }}" class="space-y-5">
                @csrf
                @method('PUT')

                <div>
                    <label class="block text-sm font-medium text-zinc-700 dark:text-zinc-300 mb-1">Nama Bahan <span
                            class="text-red-500">*</span></label>
                    <input type="text" name="nama_bahan" value="{{ old('nama_bahan', $bahan->nama_bahan) }}"
                        placeholder="Masukkan Nama Bahan"
                        class="w-full border border-zinc-300 dark:border-zinc-600 dark:bg-zinc-800 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 dark:text-zinc-100">
                </div>
                <div>
                    <label class="block text-sm font-medium text-zinc-700 dark:text-zinc-300 mb-1">Merk <span
                            class="text-xs text-zinc-400">(opsional)</span></label>
                    <input type="text" name="merk" value="{{ old('merk', $bahan->merk) }}"
                        placeholder="Masukkan Merk Bahan (Contoh: Merck)"
                        class="w-full border border-zinc-300 dark:border-zinc-600 dark:bg-zinc-800 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 dark:text-zinc-100">
                </div>

                <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-zinc-700 dark:text-zinc-300 mb-1">Sisa Botol
                            <span class="text-red-500">*</span></label>
                        <input type="number" step="any" name="stok" value="{{ old('stok', floatval($bahan->stok)) }}"
                            placeholder="Masukkan Sisa Botol" min="0"
                            class="w-full border border-zinc-300 dark:border-zinc-600 dark:bg-zinc-800 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 dark:text-zinc-100">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-zinc-700 dark:text-zinc-300 mb-1">Jumlah Botol
                            <span class="text-xs text-zinc-400">(opsional)</span></label>
                        <input type="number" name="stok_botol" value="{{ old('stok_botol', $bahan->stok_botol) }}"
                            placeholder="Masukkan Jumlah Botol" min="0"
                            class="w-full border border-zinc-300 dark:border-zinc-600 dark:bg-zinc-800 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 dark:text-zinc-100">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-zinc-700 dark:text-zinc-300 mb-1">Isi/Botol <span
                                class="text-xs text-zinc-400">(opsional)</span></label>
                        <input type="number" step="any" name="isi_per_botol" placeholder="Masukkan Isi Per Botol"
                            value="{{ old('isi_per_botol', floatval($bahan->isi_per_botol)) }}" min="0"
                            class="w-full border border-zinc-300 dark:border-zinc-600 dark:bg-zinc-800 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 dark:text-zinc-100">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-zinc-700 dark:text-zinc-300 mb-1">Satuan <span
                                class="text-red-500">*</span></label>
                        <select name="satuan"
                            class="w-full border border-zinc-300 dark:border-zinc-600 dark:bg-zinc-800 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 dark:text-zinc-100">
                            <option value="">-- Pilih Satuan --</option>
                            @foreach ($satuans as $s)
                                <option value="{{ $s }}" @selected(old('satuan', $bahan->satuan) == $s)>{{ $s }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="flex gap-2 pt-5 border-t border-zinc-200 dark:border-zinc-700">
                    <flux:button type="submit" variant="primary" icon="check">Update</flux:button>
                    <flux:button :href="route('admin.bahan')" variant="ghost" wire:navigate>Batal</flux:button>
                </div>
            </form>

        </div>

    </flux:main>
</x-layouts::app.sidebar>