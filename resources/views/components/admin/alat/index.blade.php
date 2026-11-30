<x-layouts::app.sidebar :title="$title">
    <flux:main>

        {{-- HEADER --}}
        <div class="flex justify-between items-start mb-6">
            <div>
                <h1 class="text-lg font-semibold text-zinc-800 dark:text-zinc-100">{{ $title }}</h1>
                <p class="text-sm text-zinc-500 dark:text-zinc-400 mt-0.5">Kelola daftar alat laboratorium.</p>
            </div>

            <flux:button :href="route('admin.alat.create')" variant="primary" icon="plus" wire:navigate>
                Tambah Alat
            </flux:button>
        </div>

        {{-- SEARCH BAR --}}
        <form method="GET" action="{{ route('admin.alat') }}" class="mb-4 flex gap-2">
            <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Cari nama alat..."
                class="w-full max-w-sm border border-zinc-300 dark:border-zinc-600 dark:bg-zinc-800 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 dark:text-zinc-100">
            
            <flux:button type="submit" variant="primary" icon="magnifying-glass">Cari</flux:button>
            
            @if ($search)
                <flux:button :href="route('admin.alat')" variant="ghost" icon="x-mark" wire:navigate>
                    Reset
                </flux:button>
            @endif
        </form>

        {{-- TABEL --}}
        <div class="rounded-lg border border-zinc-200 dark:border-zinc-700 bg-white dark:bg-zinc-900 overflow-hidden">
            <table class="w-full text-sm">
                <thead class="bg-zinc-50 dark:bg-zinc-900/50">
                    <tr class="border-b border-zinc-200 dark:border-zinc-700">
                        <th class="px-4 py-3 text-left font-medium text-zinc-600 dark:text-zinc-400" style="width: 5%;">No</th>
                        <th class="px-4 py-3 text-left font-medium text-zinc-600 dark:text-zinc-400" style="width: 25%;">Nama Alat</th>
                        <th class="px-4 py-3 text-left font-medium text-zinc-600 dark:text-zinc-400" style="width: 15%;">Kategori</th>
                        <th class="px-4 py-3 text-center font-medium text-zinc-600 dark:text-zinc-400" style="width: 8%;">Stok</th>
                        <th class="px-4 py-3 text-center font-medium text-zinc-600 dark:text-zinc-400" style="width: 10%;">Satuan</th>
                        <th class="px-4 py-3 text-center font-medium text-zinc-600 dark:text-zinc-400" style="width: 12%;">Ukuran</th>
                        <th class="px-4 py-3 text-center font-medium text-zinc-600 dark:text-zinc-400" style="width: 25%;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($alats as $i => $a)
                        <tr class="border-b border-zinc-100 dark:border-zinc-700/50 hover:bg-zinc-50 dark:hover:bg-zinc-800/50">
                            <td class="px-4 py-3 text-zinc-500">
                                {{ $alats->firstItem() + $i }}
                            </td>
                            <td class="px-4 py-3 font-medium text-zinc-800 dark:text-zinc-100">
                                {{ $a->nama_alat }}
                            </td>
                            <td class="px-4 py-3 text-zinc-600 dark:text-zinc-400">
                                {{ $a->kategori ?? '-' }}
                            </td>
                            <td class="px-4 py-3 text-center">
                                <span class="inline-flex px-2 py-0.5 rounded text-xs font-semibold {{ $a->stok <= 5 ? 'bg-red-100 text-red-700 dark:bg-red-900/30 dark:text-red-400' : 'bg-green-100 text-green-700 dark:bg-green-900/30 dark:text-green-400' }}">
                                    {{ $a->stok }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-center text-zinc-600 dark:text-zinc-400">
                                {{ $a->satuan ?? '-' }}
                            </td>
                            <td class="px-4 py-3 text-center text-zinc-600 dark:text-zinc-400">
                                {{ $a->ukuran->nama ?? '-' }}
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex justify-center gap-2">
                                    <flux:button :href="route('admin.alat.edit', $a->id)" size="sm" variant="ghost" icon="pencil" wire:navigate>
                                        Edit
                                    </flux:button>

                                    {{-- Tombol Hapus SweetAlert --}}
                                    <flux:button type="button" size="sm" variant="ghost" icon="trash" class="text-red-600" onclick="confirmDelete({{ $a->id }}, '{{ addslashes($a->nama_alat) }}')">
                                        Hapus
                                    </flux:button>

                                    {{-- Form Hapus Tersembunyi --}}
                                    <form id="delete-form-{{ $a->id }}" method="POST" action="{{ route('admin.alat.destroy', $a->id) }}" class="hidden">
                                        @csrf
                                        @method('DELETE')
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-12 text-center text-zinc-400">
                                Belum ada data alat
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            {{-- FOOTER TABEL & PAGINATION --}}
            <div class="px-4 py-3 border-t border-zinc-200 dark:border-zinc-700 flex flex-col sm:flex-row justify-between items-center gap-4">       
                 <div class="text-xs text-zinc-500 dark:text-zinc-400">
                    Menampilkan {{ $alats->firstItem() ?? 0 }} - {{ $alats->lastItem() ?? 0 }} dari {{ $alats->total() }} data
                </div>
                {{-- Pagination (Teks 'Showing ... results' disembunyikan) --}}
                <div class="[&_p]:hidden [&_div.hidden]:flex">
                    {{ $alats->links() }}
                </div>
            </div>
        </div>

    </flux:main>

    {{-- SCRIPT SWEETALERT UNTUK HAPUS --}}
    <script>
        function confirmDelete(id, nama) {
            Swal.fire({
                title: 'Yakin hapus?',
                text: "Data alat '" + nama + "' akan dihapus permanen!",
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