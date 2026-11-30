<x-layouts::app.sidebar :title="$title">
    <flux:main>

        {{-- HEADER --}}
        <div class="flex justify-between items-start mb-6">
            <div>
                <h1 class="text-lg font-semibold text-zinc-800 dark:text-zinc-100">{{ $title }}</h1>
                <p class="text-sm text-zinc-500 dark:text-zinc-400 mt-0.5">
                    Lihat riwayat dan detail semua pengajuan invoice.
                </p>
            </div>
        </div>

        {{-- SEARCH & FILTER --}}
        <form method="GET" action="{{ route('admin.invoice.index') }}" class="mb-4 flex flex-wrap gap-2">
            <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Cari Kode Invoice / Peminjam..."
                class="w-full sm:max-w-md border border-zinc-300 dark:border-zinc-600 dark:bg-zinc-800 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 dark:text-zinc-100">
            
            <select name="status" class="w-full sm:max-w-[200px] border border-zinc-300 dark:border-zinc-600 dark:bg-zinc-800 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 dark:text-zinc-100">
                <option value="semua" @selected($status === 'semua')>Semua Status</option>
                <option value="menunggu" @selected($status === 'menunggu')>Menunggu Verifikasi</option>
                <option value="diserahkan" @selected($status === 'diserahkan')>Sedang Dipakai</option>
                <option value="selesai" @selected($status === 'selesai')>Selesai</option>
                <option value="ditolak" @selected($status === 'ditolak')>Ditolak</option>
            </select>

            <flux:button type="submit" variant="primary" icon="magnifying-glass">Cari</flux:button>
            
            @if ($search || $status !== 'semua')
                <flux:button :href="route('admin.invoice.index')" variant="ghost" icon="x-mark" wire:navigate>Reset</flux:button>
            @endif
        </form>

        {{-- TABEL --}}
        <div class="rounded-lg border border-zinc-200 dark:border-zinc-700 bg-white dark:bg-zinc-900 overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-zinc-50 dark:bg-zinc-900/50">
                    <tr class="border-b border-zinc-200 dark:border-zinc-700">
                        <th class="px-4 py-3 text-left font-medium text-zinc-600 dark:text-zinc-400" style="width: 20%;">Kode Invoice</th>
                        <th class="px-4 py-3 text-left font-medium text-zinc-600 dark:text-zinc-400" style="width: 25%;">Peminjam</th>
                        <th class="px-4 py-3 text-left font-medium text-zinc-600 dark:text-zinc-400" style="width: 20%;">Praktikum</th>
                        <th class="px-4 py-3 text-center font-medium text-zinc-600 dark:text-zinc-400" style="width: 15%;">Status</th>
                        <th class="px-4 py-3 text-center font-medium text-zinc-600 dark:text-zinc-400" style="width: 20%;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($invoices as $inv)
                        <tr class="border-b border-zinc-100 dark:border-zinc-700/50 hover:bg-zinc-50 dark:hover:bg-zinc-800/50">
                            <td class="px-4 py-3 font-mono font-semibold text-zinc-800 dark:text-zinc-100">
                                {{ $inv->kode_invoice }}
                                <div class="text-xs text-zinc-500 font-sans font-normal mt-0.5">
                                    {{ $inv->created_at->format('d M Y, H:i') }}
                                </div>
                            </td>
                            <td class="px-4 py-3">
                                <div class="font-medium text-zinc-800 dark:text-zinc-100">{{ $inv->peminjam->nama ?? '-' }}</div>
                                <div class="text-xs text-zinc-500">{{ $inv->peminjam->identitas ?? '-' }}</div>
                            </td>
                            <td class="px-4 py-3 text-zinc-600 dark:text-zinc-400">
                                {{ $inv->praktikum->nama ?? '-' }}
                            </td>
                            <td class="px-4 py-3 text-center">
                                @php
                                    $badge = match($inv->status) {
                                        'menunggu' => 'bg-yellow-100 text-yellow-700 dark:bg-yellow-900/30 dark:text-yellow-400',
                                        'diserahkan' => 'bg-blue-100 text-blue-700 dark:bg-blue-900/30 dark:text-blue-400',
                                        'selesai' => 'bg-green-100 text-green-700 dark:bg-green-900/30 dark:text-green-400',
                                        'ditolak' => 'bg-red-100 text-red-700 dark:bg-red-900/30 dark:text-red-400',
                                        default => 'bg-zinc-100 text-zinc-700 dark:bg-zinc-800 dark:text-zinc-300',
                                    };
                                @endphp
                                <span class="inline-flex px-2 py-0.5 rounded text-xs font-semibold {{ $badge }}">
                                    {{ ucfirst($inv->status) }}
                                </span>
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex justify-center">
                                    <flux:button :href="route('admin.invoice.show', $inv->id)" size="sm" variant="primary" icon="eye">
                                        Lihat Detail
                                    </flux:button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-12 text-center text-zinc-400">
                                @if($search || $status !== 'semua')
                                    Tidak ada invoice yang cocok dengan pencarian.
                                @else
                                    Belum ada pengajuan invoice.
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            <div class="px-4 py-3 border-t border-zinc-200 dark:border-zinc-700 flex flex-col sm:flex-row justify-between items-center gap-4">
                <div class="text-xs text-zinc-500 dark:text-zinc-400">
                    Menampilkan {{ $invoices->firstItem() ?? 0 }} - {{ $invoices->lastItem() ?? 0 }} dari {{ $invoices->total() }} data
                </div>
                <div class="[&_p]:hidden [&_div.hidden]:flex">
                    {{ $invoices->links() }}
                </div>
            </div>
        </div>

    </flux:main>
</x-layouts::app.sidebar>