<x-public.layout :title="$title">
    <div class="max-w-3xl mx-auto p-4 lg:p-6">
        {{-- GLOBAL ERROR (Notifikasi Teks Biasa) --}}
        @if ($errors->any())
            <div class="mb-4 rounded-lg bg-red-100 text-red-700 dark:bg-red-900/30 dark:text-red-400 border border-red-300 dark:border-red-800 p-3">
                <ul class="list-disc list-inside text-sm space-y-1">
                    @foreach ($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        @if (session('error'))
            <div class="mb-4 rounded-lg bg-red-100 text-red-700 dark:bg-red-900/30 dark:text-red-400 border border-red-300 dark:border-red-800 p-3 text-sm">
                {{ session('error') }}
            </div>
        @endif

        <form method="POST" action="{{ route('peminjam.form.store') }}" 
              x-data="{ 
                  alats: [{}], 
                  bahans: [{}],
                  searchAlat: '',
                  searchBahan: '',
                  get filteredAlats() {
                      if (this.searchAlat === '') return {{ Js::from($alats) }};
                      const q = this.searchAlat.toLowerCase();
                      return {{ Js::from($alats) }}.filter(a =>
                          a.nama_alat.toLowerCase().includes(q)
                          || (a.ukuran?.nama ?? '').toLowerCase().includes(q)
                          || (a.satuan ?? '').toLowerCase().includes(q)
                      );
                  },
                  get filteredBahans() {
                      if (this.searchBahan === '') return {{ Js::from($bahans) }};
                      return {{ Js::from($bahans) }}.filter(b => b.nama_bahan.toLowerCase().includes(this.searchBahan.toLowerCase()));
                  }
              }">
            @csrf

            {{-- ========== STEP 1: PEMINJAM & PRAKTIKUM ========== --}}
            <div class="rounded-lg border border-zinc-200 dark:border-zinc-700 bg-white dark:bg-zinc-800 p-6 mb-4 shadow-sm">
                <h2 class="text-md font-semibold mb-4 text-zinc-800 dark:text-zinc-100 border-b border-zinc-100 dark:border-zinc-700 pb-3">
                    1. Data Peminjam & Praktikum
                </h2>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-zinc-700 dark:text-zinc-300 mb-1">
                            Tipe Peminjam <span class="text-red-500">*</span>
                        </label>
                        <select name="tipe"
                                class="w-full border border-zinc-300 dark:border-zinc-600 dark:bg-zinc-900 rounded-lg px-3 py-2 text-sm
                                       focus:outline-none focus:ring-2 focus:ring-blue-500 dark:text-zinc-100">
                            <option value="mahasiswa" @selected(old('tipe') == 'mahasiswa')>Mahasiswa</option>
                            <option value="dosen" @selected(old('tipe') == 'dosen')>Dosen</option>
                            <option value="peneliti" @selected(old('tipe') == 'peneliti')>Peneliti</option>
                        </select>
                        @error('tipe')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-zinc-700 dark:text-zinc-300 mb-1">
                            Nama Lengkap <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="nama" value="{{ old('nama') }}" placeholder="Masukkan Nama Anda"
                               class="w-full border border-zinc-300 dark:border-zinc-600 dark:bg-zinc-900 rounded-lg px-3 py-2 text-sm
                                      focus:outline-none focus:ring-2 focus:ring-blue-500 dark:text-zinc-100">
                        @error('nama')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-zinc-700 dark:text-zinc-300 mb-1">
                            NIM <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="identitas" value="{{ old('identitas') }}" placeholder="Masukkan Nim Anda"
                               class="w-full border border-zinc-300 dark:border-zinc-600 dark:bg-zinc-900 rounded-lg px-3 py-2 text-sm
                                      focus:outline-none focus:ring-2 focus:ring-blue-500 dark:text-zinc-100">
                        @error('identitas')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-zinc-700 dark:text-zinc-300 mb-1">
                            Prodi <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="prodi_instansi" value="{{ old('prodi_instansi') }}" placeholder="Masukkan Prodi Anda"
                               class="w-full border border-zinc-300 dark:border-zinc-600 dark:bg-zinc-900 rounded-lg px-3 py-2 text-sm
                                      focus:outline-none focus:ring-2 focus:ring-blue-500 dark:text-zinc-100">
                        @error('prodi_instansi')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-zinc-700 dark:text-zinc-300 mb-1">
                            No. HP <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="no_hp" value="{{ old('no_hp') }}" placeholder="Masukkan No HP anda"
                               class="w-full border border-zinc-300 dark:border-zinc-600 dark:bg-zinc-900 rounded-lg px-3 py-2 text-sm
                                      focus:outline-none focus:ring-2 focus:ring-blue-500 dark:text-zinc-100">
                        @error('no_hp')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-zinc-700 dark:text-zinc-300 mb-1">
                            Praktikum <span class="text-red-500">*</span>
                        </label>
                        <select name="praktikum_id"
                                class="w-full border border-zinc-300 dark:border-zinc-600 dark:bg-zinc-900 rounded-lg px-3 py-2 text-sm
                                       focus:outline-none focus:ring-2 focus:ring-blue-500 dark:text-zinc-100">
                            <option value="">-- Pilih Praktikum --</option>
                            @foreach ($praktikums as $pr)
                                <option value="{{ $pr->id }}" @selected(old('praktikum_id') == $pr->id)>
                                    {{ $pr->nama }}
                                </option>
                            @endforeach
                        </select>
                        @error('praktikum_id')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            {{-- ========== STEP 2: ALAT & BAHAN ========== --}}
            <div class="rounded-lg border border-zinc-200 dark:border-zinc-700 bg-white dark:bg-zinc-800 p-6 mb-4 shadow-sm">
                <h2 class="text-md font-semibold text-zinc-800 dark:text-zinc-100 border-b border-zinc-100 dark:border-zinc-700 pb-3">
                    2. Peminjaman Alat & Pemakaian Bahan
                </h2>
                <p class="text-xs text-zinc-500 dark:text-zinc-400 mt-3 mb-4">
                    Pilih minimal salah satu (Alat atau Bahan).
                </p>

                {{-- === ALAT === --}}
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-2">
                    <h3 class="font-medium text-zinc-700 dark:text-zinc-300">Peminjaman Alat</h3>
                    <input type="text" x-model="searchAlat" placeholder="Cari alat / ukuran..." 
                           class="w-full sm:w-64 text-sm border border-zinc-300 dark:border-zinc-600 rounded-lg px-3 py-1.5 dark:bg-zinc-900 dark:text-zinc-100 focus:ring-2 focus:ring-blue-500">
                </div>

                <template x-for="(row, i) in alats" :key="i">
                    <div class="mb-4 pb-4 border-b border-zinc-100 dark:border-zinc-700/50 last:border-0">
                        <div class="flex gap-2 mb-2 items-start flex-wrap">
                            <div class="flex-1 min-w-[200px]">
                                <select :name="`items_alat[${i}][alat_id]`" 
                                        @change="
                                            const opt = $event.target.selectedOptions[0];
                                            row.stok   = parseFloat(opt.dataset.stok) || 0;
                                            row.satuan = opt.dataset.satuan || '';
                                            row.ukuran = opt.dataset.ukuran || '';
                                        "
                                        class="w-full border border-zinc-300 dark:border-zinc-600 dark:bg-zinc-900 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 dark:text-zinc-100">
                                    <option value="">-- Pilih Alat --</option>
                                    <template x-for="a in filteredAlats" :key="a.id">
                                        <option :value="a.id"
                                                :data-stok="a.stok"
                                                :data-satuan="a.satuan"
                                                :data-ukuran="a.ukuran?.nama ?? ''"
                                                x-text="a.ukuran?.nama ? `${a.nama_alat} — ${a.ukuran.nama} (${a.stok} ${a.satuan})` : `${a.nama_alat} (${a.stok} ${a.satuan})`"></option>
                                    </template>
                                </select>

                                <div class="text-xs text-zinc-500 mt-1" x-show="row.satuan">
                                    Stok: <span x-text="row.stok"></span> <span x-text="row.satuan"></span>
                                    <span x-show="row.ukuran" class="text-zinc-400"> · Ukuran: <span x-text="row.ukuran"></span></span>
                                </div>
                                @error('items_alat')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="w-24">
                                <input type="number" :name="`items_alat[${i}][jumlah]`" min="1" :max="row.stok || 1" value="1" placeholder="Jumlah"
                                       class="w-full border border-zinc-300 dark:border-zinc-600 dark:bg-zinc-900 rounded-lg px-3 py-2 text-sm
                                              focus:outline-none focus:ring-2 focus:ring-blue-500 dark:text-zinc-100">
                                <div class="text-[10px] text-zinc-400 text-center mt-1">max: <span x-text="row.stok || 0"></span></div>
                            </div>

                            <div class="pt-2">
                                <button type="button" @click="alats.splice(i, 1)" x-show="alats.length > 1"
                                        class="text-red-500 hover:text-red-700 font-bold px-2">✕</button>
                            </div>
                        </div>
                    </div>
                </template>

                <button type="button" @click="alats.push({})"
                        class="text-blue-600 text-sm font-medium mt-1 hover:text-blue-800 flex items-center gap-1">
                    <span>+ Tambah Alat</span>
                </button>

                <hr class="my-6 border-zinc-200 dark:border-zinc-700">

                {{-- === BAHAN === --}}
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-2">
                    <h3 class="font-medium text-zinc-700 dark:text-zinc-300">Pemakaian Bahan</h3>
                    <input type="text" x-model="searchBahan" placeholder="Cari bahan..." 
                           class="w-full sm:w-64 text-sm border border-zinc-300 dark:border-zinc-600 rounded-lg px-3 py-1.5 dark:bg-zinc-900 dark:text-zinc-100 focus:ring-2 focus:ring-blue-500">
                </div>

                <template x-for="(row, i) in bahans" :key="i">
                    <div class="mb-4 pb-4 border-b border-zinc-100 dark:border-zinc-700/50 last:border-0">
                        <div class="flex gap-2 mb-2 items-start flex-wrap">
                            <div class="flex-1 min-w-[200px]">
                                <select :name="`items_bahan[${i}][bahan_id]`" 
                                        @change="
                                            const opt = $event.target.selectedOptions[0];
                                            row.stok   = parseFloat(opt.dataset.stok) || 0;
                                            row.botol  = parseFloat(opt.dataset.botol) || 0;
                                            row.isi    = parseFloat(opt.dataset.isi) || 0;
                                            row.satuan = opt.dataset.satuan || '';
                                        "
                                        class="w-full border border-zinc-300 dark:border-zinc-600 dark:bg-zinc-900 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 dark:text-zinc-100">
                                    <option value="">-- Pilih Bahan --</option>
                                    <template x-for="b in filteredBahans" :key="b.id">
                                        <option :value="b.id" :data-stok="b.stok" :data-botol="b.stok_botol" :data-isi="b.isi_per_botol" :data-satuan="b.satuan" x-text="b.nama_bahan"></option>
                                    </template>
                                </select>

                                <div class="text-xs text-zinc-500 mt-1" x-show="row.satuan">
                                    Botol: <span x-text="row.botol"></span> × <span x-text="row.isi"></span> · Sisa: <span x-text="row.stok"></span> <span x-text="row.satuan"></span>
                                </div>
                            </div> 

                            <div class="pt-2">
                                <button type="button" @click="bahans.splice(i, 1)" x-show="bahans.length > 1"
                                        class="text-red-500 hover:text-red-700 font-bold px-2">✕</button>
                            </div>
                        </div>
                    </div>
                </template>

                <button type="button" @click="bahans.push({})"
                        class="text-blue-600 text-sm font-medium mt-1 hover:text-blue-800 flex items-center gap-1">
                    <span>+ Tambah Bahan</span>
                </button>
            </div>

            {{-- ========== KETERANGAN ========== --}}
            <div class="rounded-lg border border-zinc-200 dark:border-zinc-700 bg-white dark:bg-zinc-800 p-6 mb-4 shadow-sm">
                <label class="block text-sm font-medium text-zinc-700 dark:text-zinc-300 mb-1">
                    Keterangan <span class="text-red-500">*</span>
                </label>
                <textarea name="keterangan" rows="2"
                          class="w-full border border-zinc-300 dark:border-zinc-600 dark:bg-zinc-900 rounded-lg px-3 py-2 text-sm
                                 focus:outline-none focus:ring-2 focus:ring-blue-500 dark:text-zinc-100"
                          placeholder="Catatan tambahan...">{{ old('keterangan') }}</textarea>
                @error('keterangan')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- ========== TOMBOL ========== --}}
            <div class="flex gap-2">
                <flux:button type="submit" variant="primary" icon="check" class="w-full sm:w-auto">Kirim Pengajuan</flux:button>
            </div>
        </form>
    </div>
</x-public.layout>