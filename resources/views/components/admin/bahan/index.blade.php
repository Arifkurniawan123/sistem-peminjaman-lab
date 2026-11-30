<x-layouts::app.sidebar :title="$title">
    <flux:main>

        {{-- HEADER --}}
        <div class="flex justify-between items-start mb-6">
            <div>
                <h1 class="text-lg font-semibold text-zinc-800 dark:text-zinc-100">{{ $title }}</h1>
                <p class="text-sm text-zinc-500 dark:text-zinc-400 mt-0.5">Kelola daftar bahan laboratorium.</p>
            </div>

            <flux:button :href="route('admin.bahan.create')" variant="primary" icon="plus" wire:navigate>
                Tambah Bahan
            </flux:button>
        </div>

        {{-- SEARCH BAR --}}
        <form method="GET" action="{{ route('admin.bahan') }}" class="mb-4 flex gap-2">
            <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Cari nama bahan atau merk..."
                class="w-full max-w-sm border border-zinc-300 dark:border-zinc-600 dark:bg-zinc-800 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 dark:text-zinc-100">
            
            <flux:button type="submit" variant="primary" icon="magnifying-glass">Cari</flux:button>
            
            @if ($search)
                <flux:button :href="route('admin.bahan')" variant="ghost" icon="x-mark" wire:navigate>Reset</flux:button>
            @endif
        </form>

        {{-- TABEL --}}
        <div class="rounded-lg border border-zinc-200 dark:border-zinc-700 bg-white dark:bg-zinc-900 overflow-hidden">
            <table class="w-full text-sm">
                <thead class="bg-zinc-50 dark:bg-zinc-900/50">
                    <tr class="border-b border-zinc-200 dark:border-zinc-700">
                        <th class="px-4 py-3 text-left font-medium text-zinc-600 dark:text-zinc-400" style="width: 5%;">No</th>
                        <th class="px-4 py-3 text-left font-medium text-zinc-600 dark:text-zinc-400" style="width: 25%;">Nama Bahan</th>
                        <th class="px-4 py-3 text-left font-medium text-zinc-600 dark:text-zinc-400" style="width: 15%;">Merk</th>
                        <th class="px-4 py-3 text-left font-medium text-zinc-600 dark:text-zinc-400" style="width: 25%;">Stok</th>
                        <th class="px-4 py-3 text-center font-medium text-zinc-600 dark:text-zinc-400" style="width: 10%;">Satuan</th>
                        <th class="px-4 py-3 text-center font-medium text-zinc-600 dark:text-zinc-400" style="width: 20%;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($bahans as $i => $b)
                        <tr class="border-b border-zinc-100 dark:border-zinc-700/50 hover:bg-zinc-50 dark:hover:bg-zinc-800/50">
                            <td class="px-4 py-3 text-zinc-500">{{ $bahans->firstItem() + $i }}</td>
                            <td class="px-4 py-3 font-medium text-zinc-800 dark:text-zinc-100">{{ $b->nama_bahan }}</td>
                            <td class="px-4 py-3 text-zinc-600 dark:text-zinc-400">{{ $b->merk ?? '-' }}</td>
                            <td class="px-4 py-3">
                                @php
                                    // Total stok = (botol x isi/botol) + sisa. Kalau botol 0, otomatis = sisa saja.
                                    $tampilStok = $b->total_stok;
                                @endphp

                                @if ($b->stok_botol > 0)
                                    <div class="font-semibold text-zinc-800 dark:text-zinc-100">
                                        {{ floatval($b->total_stok) }} {{ $b->satuan }}
                                    </div>
                                    <div class="text-xs text-zinc-500 mt-0.5 space-y-0.5">
                                        <div>{{ $b->stok_botol }} botol tertutup <span class="text-zinc-400">({{ floatval($b->stok_botol * $b->isi_per_botol) }} {{ $b->satuan }})</span></div>
                                        @if ($b->stok > 0)
                                            <div>sisa botol <span class="text-zinc-400">({{ floatval($b->stok) }} {{ $b->satuan }})</span></div>
                                        @endif
                                    </div>
                                @else
                                    <span class="inline-flex px-2 py-0.5 rounded text-xs font-semibold {{ $tampilStok <= 5 ? 'bg-red-100 text-red-700 dark:bg-red-900/30 dark:text-red-400' : 'bg-green-100 text-green-700 dark:bg-green-900/30 dark:text-green-400' }}">
                                        {{ floatval($tampilStok) }}
                                    </span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-center text-zinc-600 dark:text-zinc-400">{{ $b->satuan }}</td>
                            <td class="px-4 py-3">
                                <div class="flex justify-center gap-2">
                                    <flux:button :href="route('admin.bahan.edit', $b->id)" size="sm" variant="ghost" icon="pencil" wire:navigate>Edit</flux:button>
                                    
                                    <flux:button type="button" size="sm" variant="ghost" icon="trash" class="text-red-600" onclick="confirmDelete({{ $b->id }}, '{{ addslashes($b->nama_bahan) }}')">Hapus</flux:button>
                                    
                                    <form id="delete-form-{{ $b->id }}" method="POST" action="{{ route('admin.bahan.destroy', $b->id) }}" class="hidden">
                                        @csrf
                                        @method('DELETE')
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-12 text-center text-zinc-400">Belum ada data bahan</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            {{-- FOOTER TABEL & PAGINATION --}}
            <div class="px-4 py-3 border-t border-zinc-200 dark:border-zinc-700 flex flex-col sm:flex-row justify-between items-center gap-4">    
                <div class="text-xs text-zinc-500 dark:text-zinc-400">
                    Menampilkan {{ $bahans->firstItem() ?? 0 }} - {{ $bahans->lastItem() ?? 0 }} dari {{ $bahans->total() }} data
                </div>
                <div class="[&_p]:hidden [&_div.hidden]:flex">
                    {{ $bahans->links() }}
                </div>
            </div>
        </div>

    </flux:main>

    {{-- SCRIPT SWEETALERT UNTUK HAPUS --}}
    <script>
        function confirmDelete(id, nama) {
            Swal.fire({
                title: 'Yakin hapus?',
                text: "Data bahan '" + nama + "' akan dihapus permanen!",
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