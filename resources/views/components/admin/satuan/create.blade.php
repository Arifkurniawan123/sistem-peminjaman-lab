<x-layouts::app.sidebar :title="$title">
    <flux:main>

        <div class="mb-6">
            <h1 class="text-lg font-semibold text-zinc-800 dark:text-zinc-100">{{ $title }}</h1>
            <p class="text-sm text-zinc-500 dark:text-zinc-400 mt-0.5">
                Tambah satuan baru untuk alat atau bahan.
            </p>
        </div>

        <div class="rounded-lg border border-zinc-200 dark:border-zinc-700 bg-white dark:bg-zinc-900 p-6 max-w-xl">

            {{-- TAMPILAN ERROR VALIDASI --}}
            @if ($errors->any())
                <div class="mb-6 px-6 py-4 rounded-lg bg-red-50 border border-red-200 dark:bg-red-900/20 dark:border-red-800">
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

            <form method="POST" action="{{ route('admin.satuan.store') }}" class="space-y-5"
                  x-data="{ submitting: false }" 
                  @submit="submitting = true">
                @csrf

                {{-- Nama --}}
                <div>
                    <label class="block text-sm font-medium text-zinc-700 dark:text-zinc-300 mb-1">
                        Nama Satuan <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="nama" value="{{ old('nama') }}"
                           placeholder="Masukkan Nama Satuan"
                           class="w-full border border-zinc-300 dark:border-zinc-600 dark:bg-zinc-800 rounded-lg px-3 py-2 text-sm
                                  focus:outline-none focus:ring-2 focus:ring-blue-500 dark:text-zinc-100">
                    @error('nama')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Tipe --}}
                <div>
                    <label class="block text-sm font-medium text-zinc-700 dark:text-zinc-300 mb-1">
                        Tipe <span class="text-red-500">*</span>
                    </label>
                    <select name="tipe"
                            class="w-full border border-zinc-300 dark:border-zinc-600 dark:bg-zinc-800 rounded-lg px-3 py-2 text-sm
                                   focus:outline-none focus:ring-2 focus:ring-blue-500 dark:text-zinc-100">
                        <option value="">-- Pilih Tipe --</option>
                        <option value="alat" @selected(old('tipe') == 'alat')>Alat</option>
                        <option value="bahan" @selected(old('tipe') == 'bahan')>Bahan</option>
                    </select>
                    @error('tipe')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                    <p class="text-xs text-zinc-500 mt-1">
                        Pilih "Alat" kalau satuan ini untuk alat (pcs, unit). "Bahan" kalau untuk bahan (g, mL).
                    </p>
                </div>

                {{-- Tombol --}}
                <div class="flex gap-2 pt-5 border-t border-zinc-200 dark:border-zinc-700">
                    <flux:button type="submit" variant="primary" icon="check" x-bind:disabled="submitting">
                        <span x-show="!submitting">Simpan</span>
                        <span x-show="submitting" x-cloak>Menyimpan...</span>
                    </flux:button>
                    <flux:button :href="route('admin.satuan')" variant="ghost" wire:navigate>Batal</flux:button>
                </div>
            </form>

        </div>

    </flux:main>
</x-layouts::app.sidebar>