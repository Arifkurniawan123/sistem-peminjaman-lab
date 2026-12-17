<x-public.layout :title="$title">
    <div class="max-w-3xl mx-auto p-6 relative">

        {{-- TOAST NOTIFIKASI MELAYANG (SUKSES/ERROR DARI SESSION) --}}
        @if (session('success') || session('error'))
            <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 4000)" x-transition
                 class="fixed top-5 right-5 z-50 flex items-center p-4 w-full max-w-sm rounded-lg shadow-lg border
                        {{ session('success') ? 'bg-green-50 border-green-200 text-green-800 dark:bg-green-900/30 dark:border-green-800 dark:text-green-400' : 'bg-red-50 border-red-200 text-red-800 dark:bg-red-900/30 dark:border-red-800 dark:text-red-400' }}">
                <div class="ms-3 text-sm font-medium">{{ session('success') ?? session('error') }}</div>
                <button @click="show = false" type="button" class="ms-auto p-1.5 text-current">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>
        @endif

        <div class="text-center mb-8">
            <h1 class="text-2xl font-bold text-zinc-800 dark:text-zinc-100">Cek Status Peminjaman</h1>
        </div>

        {{-- GLOBAL ERROR VALIDASI --}}
        @if ($errors->any())
            <div class="mb-6 rounded-lg bg-red-100 text-red-700 dark:bg-red-900/30 dark:text-red-400 border border-red-300 dark:border-red-800 p-4">
                <p class="font-semibold text-sm mb-1">Terjadi kesalahan:</p>
                <ul class="list-disc list-inside text-sm space-y-1">
                    @foreach ($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="GET" action="{{ route('peminjam.cek-order') }}" class="mb-8 flex gap-2 max-w-xl mx-auto">
            <input type="text" name="kode_invoice" value="{{ request('kode_invoice') }}" placeholder="Contoh: INV-20261102-ABCD" required
                class="flex-1 border border-zinc-300 dark:border-zinc-600 dark:bg-zinc-900 rounded-lg px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 dark:text-zinc-100">
            <flux:button type="submit" variant="primary" class="px-6">Cek</flux:button>
        </form>

        @if ($invoice)
            <div class="bg-white dark:bg-zinc-800 rounded-xl border border-zinc-200 dark:border-zinc-700 shadow-sm overflow-hidden">
                @php
                    $statusColor = match($invoice->status) {
                        'selesai' => 'bg-green-100 text-green-800',
                        'ditolak' => 'bg-red-100 text-red-800',
                        default => 'bg-yellow-100 text-yellow-800',
                    };
                    $terkunci = in_array($invoice->status, ['selesai', 'ditolak']);
                @endphp

                <div class="p-6 border-b border-zinc-200 dark:border-zinc-700 flex justify-between items-center">
                    <div>
                        <h2 class="text-lg font-bold text-zinc-800 dark:text-zinc-100">{{ $invoice->kode_invoice }}</h2>
                        <p class="text-sm text-zinc-500">{{ $invoice->created_at->format('d M Y, H:i') }}</p>
                    </div>
                    <span class="px-3 py-1 rounded-full text-xs font-bold {{ $statusColor }}">{{ strtoupper($invoice->status) }}</span>
                </div>

                @if(in_array($invoice->status, ['selesai', 'ditolak']))
                    <div class="p-4 bg-blue-50 dark:bg-blue-900/20 border-b border-blue-100 dark:border-blue-800 text-sm text-blue-800 dark:text-blue-300">
                        Transaksi ini sudah <b>{{ $invoice->status }}</b>, jadi jumlah tidak bisa diusulkan lagi.
                    </div>
                @endif

                <form method="POST" action="{{ route('peminjam.cek-order.proses') }}">
                    @csrf
                    <input type="hidden" name="invoice_id" value="{{ $invoice->id }}">

                    {{-- ALAT (Hanya Read Only, Tidak Bisa Diusulkan) --}}
                    @if ($invoice->peminjamanAlat->count() > 0)
                        <div class="p-6 border-b border-zinc-200 dark:border-zinc-700 bg-zinc-50 dark:bg-zinc-900/50">
                            <h3 class="font-semibold text-zinc-800 dark:text-zinc-100 mb-3">Peminjaman Alat</h3>
                            <p class="text-xs text-zinc-500 mb-4 italic">Jumlah alat yang sudah disetujui tidak dapat diubah secara mandiri. Silakan hubungi admin jika ada kendala.</p>
                            
                            @foreach ($invoice->peminjamanAlat as $alat)
                                <div class="flex justify-between items-center py-3 text-sm border-b border-zinc-200 dark:border-zinc-700 last:border-0">
                                    <div>
                                        <span class="text-zinc-800 dark:text-zinc-200 font-medium">{{ $alat->alat->nama_alat }}</span>
                                        @if($alat->alat?->ukuran)
                                            <span class="text-xs text-zinc-500">({{ $alat->alat->ukuran->nama }})</span>
                                        @endif
                                        <flux:badge :color="$alat->status_color" size="sm" class="ml-2">{{ $alat->status_label }}</flux:badge>
                                    </div>
                                    <div class="font-bold text-zinc-800 dark:text-zinc-100">
                                        {{ $alat->jumlah }} unit
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif

                    {{-- BAHAN (Bisa Diusulkan) --}}
                    @if ($invoice->pemakaianBahan->count() > 0)
                        <div class="p-6">
                            <h3 class="font-semibold text-zinc-800 dark:text-zinc-100 mb-4">Pemakaian Bahan</h3>
                            @foreach ($invoice->pemakaianBahan as $index => $item)
                                <div class="mb-4 p-4 bg-zinc-50 dark:bg-zinc-900/50 rounded-lg border border-zinc-200 dark:border-zinc-700">
                                    <div class="flex justify-between items-center mb-2">
                                        <div>
                                            <span class="font-medium text-zinc-800 dark:text-zinc-100">{{ $item->bahan->nama_bahan }}</span>
                                            <flux:badge :color="$item->status_color" size="sm" class="ml-2">{{ $item->status_label }}</flux:badge>
                                        </div>
                                        @if($item->status_perubahan === 'menunggu')
                                            <span class="text-[10px] text-yellow-600 font-semibold bg-yellow-100 px-2 py-0.5 rounded">
                                                Usulan dikirim: {{ floatval($item->jumlah_usulan) }} (Menunggu Admin)
                                            </span>
                                        @endif
                                    </div>
                                    <div class="flex items-center gap-2 mt-2">
                                        <input type="hidden" name="bahan[{{ $index }}][id]" value="{{ $item->id }}">
                                        <label class="text-sm text-zinc-600 dark:text-zinc-400">Jumlah Pakai:</label>
                                        <input type="number" step="any" name="bahan[{{ $index }}][jumlah]" 
                                               value="{{ floatval($item->jumlah_usulan ?? $item->jumlah) }}" 
                                               min="{{ floatval($item->jumlah) }}" 
                                               max="{{ floatval($item->jumlah) + floatval($item->bahan->total_stok) }}" 
                                               title="Minimal {{ floatval($item->jumlah) }}, maksimal {{ floatval($item->jumlah) + floatval($item->bahan->total_stok) }} {{ $item->bahan->satuan }}"
                                               @disabled($terkunci || $item->isDitolak() || $item->isMenunggu() || $item->status_perubahan === 'menunggu')
                                               class="w-24 border border-zinc-300 dark:border-zinc-600 dark:bg-zinc-800 rounded-lg px-3 py-1 text-sm dark:text-zinc-100 disabled:opacity-50">
                                        <span class="text-xs text-zinc-500 dark:text-zinc-400">{{ $item->bahan->satuan }} (Stok: {{ floatval($item->bahan->total_stok) }})</span>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        
                        {{-- TOMBOL USULAN --}}
                        @unless ($terkunci)
                        <div class="p-6 border-t border-zinc-200 dark:border-zinc-700">
                            <button type="submit" class="w-full bg-blue-600 text-white rounded-lg py-3 font-medium hover:bg-blue-700 transition-colors">
                                Kirim Usulan Perubahan ke Admin
                            </button>
                        </div>
                        @endunless
                    @endif
                    
                </form>

                <div class="p-4 border-t border-zinc-200 dark:border-zinc-700 text-center text-sm">
                    <a href="{{ route('peminjam.invoice.show', $invoice->kode_invoice) }}" class="text-blue-600 hover:underline font-medium">← Kembali ke Invoice</a>
                </div>
            </div>
        @elseif(request('kode_invoice'))
            <div class="text-center p-8 bg-white dark:bg-zinc-800 rounded-xl border border-red-200 dark:border-red-800">
                <p class="text-red-600 dark:text-red-400">Kode invoice tidak ditemukan.</p>
            </div>
        @endif
    </div>

    {{-- AUTO REFRESH SELAMA STATUS BELUM FINAL --}}
    @if($invoice && !in_array($invoice->status, ['selesai', 'ditolak']))
        <script>
            setInterval(() => {
                if (document.hidden) return;

                // skip kalau user sedang mengetik di input/select/textarea
                const active = document.activeElement;
                if (active && ['INPUT', 'SELECT', 'TEXTAREA'].includes(active.tagName)) return;

                window.location.reload();
            }, 15000);
        </script>
    @endif
</x-public.layout>