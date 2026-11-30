<x-layouts::app.sidebar :title="$title">
    <flux:main>

        <div class="mb-6">
            <h1 class="text-lg font-semibold text-zinc-800 dark:text-zinc-100">{{ $title }}</h1>
            <p class="text-sm text-zinc-500 dark:text-zinc-400 mt-0.5">
                Ubah data peminjam: <span class="font-medium">{{ $peminjam->nama }}</span>
            </p>
        </div>

        <div class="rounded-lg border border-zinc-200 dark:border-zinc-700 bg-white dark:bg-zinc-900 p-6 max-w-2xl">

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

            <form method="POST" action="{{ route('admin.peminjam.update', $peminjam->id) }}" class="space-y-5"
                  x-data="{ submitting: false }" 
                  @submit="submitting = true">
                @csrf
                @method('PUT')

                {{-- Nama --}}
                <div>
                    <label class="block text-sm font-medium text-zinc-700 dark:text-zinc-300 mb-1">
                        Nama Lengkap <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="nama" value="{{ old('nama', $peminjam->nama) }}" placeholder="Ubah nama"
                           class="w-full border border-zinc-300 dark:border-zinc-600 dark:bg-zinc-800 rounded-lg px-3 py-2 text-sm
                                  focus:outline-none focus:ring-2 focus:ring-blue-500 dark:text-zinc-100">
                    @error('nama')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Tipe --}}
                <div>
                    <label class="block text-sm font-medium text-zinc-700 dark:text-zinc-300 mb-1">
                        Tipe Peminjam <span class="text-red-500">*</span>
                    </label>
                    <select name="tipe"
                            class="w-full border border-zinc-300 dark:border-zinc-600 dark:bg-zinc-800 rounded-lg px-3 py-2 text-sm
                                   focus:outline-none focus:ring-2 focus:ring-blue-500 dark:text-zinc-100">
                        <option value="">-- Pilih Tipe --</option>
                        <option value="mahasiswa" @selected(old('tipe', $peminjam->tipe) == 'mahasiswa')>Mahasiswa</option>
                        <option value="dosen" @selected(old('tipe', $peminjam->tipe) == 'dosen')>Dosen</option>
                        <option value="peneliti" @selected(old('tipe', $peminjam->tipe) == 'peneliti')>Peneliti</option>
                    </select>
                    @error('tipe')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Praktikum (Wajib) --}}
                <div>
                    <label class="block text-sm font-medium text-zinc-700 dark:text-zinc-300 mb-1">
                        Praktikum <span class="text-red-500">*</span>
                    </label>
                    <select name="praktikum_id"
                            class="w-full border border-zinc-300 dark:border-zinc-600 dark:bg-zinc-800 rounded-lg px-3 py-2 text-sm
                                   focus:outline-none focus:ring-2 focus:ring-blue-500 dark:text-zinc-100">
                        <option value="">-- Pilih Praktikum --</option>
                        @foreach($praktikums as $prak)
                            <option value="{{ $prak->id }}" @selected(old('praktikum_id', $peminjam->praktikum_id) == $prak->id)>
                                {{ $prak->nama }}
                            </option>
                        @endforeach
                    </select>
                    @error('praktikum_id')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Identitas --}}
                <div>
                    <label class="block text-sm font-medium text-zinc-700 dark:text-zinc-300 mb-1">
                        NIM <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="identitas" value="{{ old('identitas', $peminjam->identitas) }}" placeholder="Ubah Nim"
                           class="w-full border border-zinc-300 dark:border-zinc-600 dark:bg-zinc-800 rounded-lg px-3 py-2 text-sm
                                  focus:outline-none focus:ring-2 focus:ring-blue-500 dark:text-zinc-100">
                    @error('identitas')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Prodi/Instansi --}}
                <div>
                    <label class="block text-sm font-medium text-zinc-700 dark:text-zinc-300 mb-1">
                        Prodi <span class="text-zinc-400"></span>
                    </label>
                    <input type="text" name="prodi_instansi" value="{{ old('prodi_instansi', $peminjam->prodi_instansi) }}" placeholder="Ubah Prodi"
                           class="w-full border border-zinc-300 dark:border-zinc-600 dark:bg-zinc-800 rounded-lg px-3 py-2 text-sm
                                  focus:outline-none focus:ring-2 focus:ring-blue-500 dark:text-zinc-100"> 
                    @error('prodi_instansi')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- No HP --}}
                <div>
                    <label class="block text-sm font-medium text-zinc-700 dark:text-zinc-300 mb-1">
                        No. HP <span class="text-zinc-400">(opsional)</span>
                    </label>
                    <input type="text" name="no_hp" value="{{ old('no_hp', $peminjam->no_hp) }}" placeholder="Ubah No HP"
                           class="w-full border border-zinc-300 dark:border-zinc-600 dark:bg-zinc-800 rounded-lg px-3 py-2 text-sm
                                  focus:outline-none focus:ring-2 focus:ring-blue-500 dark:text-zinc-100">
                    @error('no_hp')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Tombol --}}
                <div class="flex gap-2 pt-5 border-t border-zinc-200 dark:border-zinc-700">
                    <flux:button type="submit" variant="primary" icon="check" x-bind:disabled="submitting">
                        <span x-show="!submitting">Update</span>
                        <span x-show="submitting" x-cloak>Menyimpan...</span>
                    </flux:button>
                    <flux:button :href="route('admin.peminjam')" variant="ghost" wire:navigate>Batal</flux:button>
                </div>

            </form>

        </div>

    </flux:main>
</x-layouts::app.sidebar>