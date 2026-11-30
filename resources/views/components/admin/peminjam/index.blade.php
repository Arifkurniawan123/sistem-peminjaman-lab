<x-layouts::app.sidebar :title="$title">
    <flux:main>

        {{-- HEADER --}}
        <div class="flex justify-between items-start mb-6">
            <div>
                <h1 class="text-lg font-semibold text-zinc-800 dark:text-zinc-100">{{ $title }}</h1>
                <p class="text-sm text-zinc-500 dark:text-zinc-400 mt-0.5">
                    Kelola data peminjam (mahasiswa, dosen, peneliti) beserta praktikumnya.
                </p>
            </div>

            <flux:button :href="route('admin.peminjam.create')" variant="primary" icon="plus" wire:navigate>
                Tambah Peminjam
            </flux:button>
        </div>

        {{-- SEARCH BAR & FILTER TIPE --}}
        <form method="GET" action="{{ route('admin.peminjam') }}" class="mb-4 flex flex-col sm:flex-row gap-2">
            <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Cari nama peminjam / praktikum..."
                class="w-full sm:max-w-md border border-zinc-300 dark:border-zinc-600 dark:bg-zinc-800 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 dark:text-zinc-100">
            
            <select name="tipe" class="w-full sm:max-w-[150px] border border-zinc-300 dark:border-zinc-600 dark:bg-zinc-800 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 dark:text-zinc-100">
                <option value="">Semua Tipe</option>
                <option value="mahasiswa" @selected($tipe == 'mahasiswa')>Mahasiswa</option>
                <option value="dosen" @selected($tipe == 'dosen')>Dosen</option>
                <option value="peneliti" @selected($tipe == 'peneliti')>Peneliti</option>
            </select>

            <flux:button type="submit" variant="primary" icon="magnifying-glass">Cari</flux:button>
            
            @if ($search || $tipe)
                <flux:button :href="route('admin.peminjam')" variant="ghost" icon="x-mark" wire:navigate>Reset</flux:button>
            @endif
        </form>

        {{-- TABEL --}}
        <div class="rounded-lg border border-zinc-200 dark:border-zinc-700 bg-white dark:bg-zinc-900 overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-zinc-50 dark:bg-zinc-900/50">
                    <tr class="border-b border-zinc-200 dark:border-zinc-700">
                        <th class="px-4 py-3 text-left font-medium text-zinc-600 dark:text-zinc-400" style="width: 5%;">No</th>
                        <th class="px-4 py-3 text-left font-medium text-zinc-600 dark:text-zinc-400" style="width: 20%;">Nama</th>
                        <th class="px-4 py-3 text-left font-medium text-zinc-600 dark:text-zinc-400" style="width: 12%;">Nim</th>
                        <th class="px-4 py-3 text-left font-medium text-zinc-600 dark:text-zinc-400" style="width: 10%;">Tipe</th>
                        <th class="px-4 py-3 text-left font-medium text-zinc-600 dark:text-zinc-400" style="width: 18%;">Praktikum</th>
                        <th class="px-4 py-3 text-left font-medium text-zinc-600 dark:text-zinc-400" style="width: 15%;">Prodi</th>
                        <th class="px-4 py-3 text-center font-medium text-zinc-600 dark:text-zinc-400" style="width: 20%;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($peminjams as $i => $p)
                        <tr class="border-b border-zinc-100 dark:border-zinc-700/50 hover:bg-zinc-50 dark:hover:bg-zinc-800/50">
                            <td class="px-4 py-3 text-zinc-500">{{ $peminjams->firstItem() + $i }}</td>
                            <td class="px-4 py-3">
                                <div class="font-medium text-zinc-800 dark:text-zinc-100">{{ $p->nama }}</div>
                                @if($p->no_hp)
                                    <div class="text-xs text-zinc-500">{{ $p->no_hp }}</div>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-zinc-600 dark:text-zinc-400 font-mono">
                                {{ $p->identitas ?? '-' }}
                            </td>
                            <td class="px-4 py-3">
                                <flux:badge :color="$p->tipe_color" size="sm">
                                    {{ $p->tipe_label }}
                                </flux:badge>
                            </td>

                            {{-- ✅ KOLOM PRAKTIKUM: dari invoice terakhir, fallback ke praktikum_id --}}
                            <td class="px-4 py-3">
                                @if($p->praktikum_terakhir_nama)
                                    <span class="inline-flex px-2 py-0.5 rounded text-xs font-semibold bg-purple-100 text-purple-700 dark:bg-purple-900/30 dark:text-purple-400"
                                          title="Praktikum dari transaksi terakhir">
                                        {{ $p->praktikum_terakhir_nama }}
                                    </span>
                                @else
                                    <span class="text-zinc-400">-</span>
                                @endif
                            </td>

                            <td class="px-4 py-3 text-zinc-600 dark:text-zinc-400">
                                {{ $p->prodi_instansi ?? '-' }}
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex justify-center gap-2">
                                    <flux:button :href="route('admin.peminjam.edit', $p->id)" size="sm" variant="ghost" icon="pencil" wire:navigate>
                                        Edit
                                    </flux:button>
                                    
                                    <flux:button type="button" size="sm" variant="ghost" icon="trash" class="text-red-600" onclick="confirmDelete({{ $p->id }}, '{{ addslashes($p->nama) }}')">
                                        Hapus
                                    </flux:button>
                                    
                                    <form id="delete-form-{{ $p->id }}" method="POST" action="{{ route('admin.peminjam.destroy', $p->id) }}" class="hidden">
                                        @csrf
                                        @method('DELETE')
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-12 text-center text-zinc-400">
                                @if(request('search') || request('tipe'))
                                    Tidak ada peminjam yang cocok dengan pencarian.
                                @else
                                    Belum ada data peminjam.
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            {{-- FOOTER TABEL & PAGINATION --}}
            <div class="px-4 py-3 border-t border-zinc-200 dark:border-zinc-700 flex flex-col sm:flex-row justify-between items-center gap-4">
                <div class="text-xs text-zinc-500 dark:text-zinc-400">
                    Menampilkan {{ $peminjams->firstItem() ?? 0 }} - {{ $peminjams->lastItem() ?? 0 }} dari {{ $peminjams->total() }} data
                </div>
                
                <div class="[&_p]:hidden [&_div.hidden]:flex">
                    {{ $peminjams->links() }}
                </div>
            </div>
        </div>

    </flux:main>

    {{-- SCRIPT SWEETALERT UNTUK HAPUS --}}
    <script>
        function confirmDelete(id, nama) {
            Swal.fire({
                title: 'Yakin hapus?',
                text: "Data peminjam '" + nama + "' akan dihapus permanen!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal',
                background: document.documentElement.classList.contains('dark') ? '#18181b' : '#ffffff',
                color: document.documentElement.classList.contains('dark') ? '#f4f4f5' : '#18181b',
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('delete-form-' + id).submit();
                }
            });
        }
    </script>
</x-layouts::app.sidebar>