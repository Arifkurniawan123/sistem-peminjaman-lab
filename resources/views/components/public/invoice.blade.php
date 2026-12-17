<x-public.layout :title="$title">
    <div class="max-w-3xl mx-auto p-4 lg:p-8 relative">

        {{-- TOAST NOTIFIKASI MELAYANG (ALPINE.JS) --}}
        @if (session('success') || session('error'))
            <div x-data="{ show: true }" 
                 x-show="show" 
                 x-init="setTimeout(() => show = false, 4000)" 
                 x-transition:enter="transition ease-out duration-300"
                 x-transition:enter-start="opacity-0 translate-y-2"
                 x-transition:enter-end="opacity-100 translate-y-0"
                 x-transition:leave="transition ease-in duration-200"
                 x-transition:leave-start="opacity-100 translate-y-0"
                 x-transition:leave-end="opacity-0 translate-y-2"
                 class="fixed top-5 right-5 z-50 flex items-center p-4 w-full max-w-sm rounded-lg shadow-lg border
                        {{ session('success') ? 'bg-green-50 border-green-200 text-green-800 dark:bg-green-900/30 dark:border-green-800 dark:text-green-400' : 'bg-red-50 border-red-200 text-red-800 dark:bg-red-900/30 dark:border-red-800 dark:text-red-400' }}">
                <div class="ms-3 text-sm font-medium">
                    {{ session('success') ?? session('error') }}
                </div>
                <button @click="show = false" type="button" 
                        class="ms-auto -mx-1.5 -my-1.5 rounded-lg focus:ring-2 p-1.5 inline-flex items-center justify-center h-8 w-8 
                               {{ session('success') ? 'text-green-500 hover:bg-green-200 dark:text-green-400 dark:hover:bg-green-800' : 'text-red-500 hover:bg-red-200 dark:text-red-400 dark:hover:bg-red-800' }}">
                    <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 14">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6"/>
                    </svg>
                </button>
            </div>
        @endif

        {{-- STATUS BOX --}}
        @php
            $statusLabel = 'Menunggu Verifikasi';
            $statusColor = 'border-yellow-200 bg-yellow-50 text-yellow-800 dark:border-yellow-800 dark:bg-yellow-900/20 dark:text-yellow-300';
            if ($invoice->status === 'diserahkan') {
                $statusLabel = 'Sedang Dipakai';
                $statusColor = 'border-blue-200 bg-blue-50 text-blue-800 dark:border-blue-800 dark:bg-blue-900/20 dark:text-blue-300';
            } elseif ($invoice->status === 'selesai') {
                $statusLabel = 'Selesai';
                $statusColor = 'border-green-200 bg-green-50 text-green-800 dark:border-green-800 dark:bg-green-900/20 dark:text-green-300';
            } elseif ($invoice->status === 'ditolak') {
                $statusLabel = 'Ditolak';
                $statusColor = 'border-red-200 bg-red-50 text-red-800 dark:border-red-800 dark:bg-red-900/20 dark:text-red-300';
            }
        @endphp

        <div class="mb-6 rounded-xl border {{ $statusColor }} p-6 text-center shadow-sm">
            <div class="text-sm font-medium">Status Peminjaman</div>
            <div class="mt-1 text-2xl font-bold">{{ $statusLabel }}</div>
        </div>

        {{-- KODE INVOICE --}}
        <div class="mb-6 rounded-xl border border-zinc-200 bg-white dark:bg-zinc-800 dark:border-zinc-700 p-5 shadow-sm">
            <div class="text-xs text-zinc-500">Kode Invoice</div>
            <div class="mt-1 flex items-center gap-3">
                <span class="font-mono text-lg font-bold text-zinc-800 dark:text-zinc-100">{{ $invoice->kode_invoice }}</span>
                <button type="button" onclick="navigator.clipboard.writeText('{{ $invoice->kode_invoice }}'); this.innerText='Tersalin!'" class="text-xs text-blue-600 hover:underline">Salin</button>
            </div>
        </div>

        {{-- DETAIL PEMINJAM --}}
        <div class="mb-6 rounded-xl border border-zinc-200 bg-white dark:bg-zinc-800 dark:border-zinc-700 shadow-sm">
            <div class="border-b border-zinc-200 dark:border-zinc-700 p-5">
                <h2 class="font-semibold text-zinc-800 dark:text-zinc-100">Detail Peminjam</h2>
            </div>
            <div class="divide-y divide-zinc-200 dark:divide-zinc-700">
                <div class="p-4 flex justify-between text-sm">
                    <span class="text-zinc-500">Nama</span>
                    <span class="font-medium text-zinc-800 dark:text-zinc-100">{{ $invoice->peminjam->nama }}</span>
                </div>
                <div class="p-4 flex justify-between text-sm">
                    <span class="text-zinc-500">Praktikum</span>
                    <span class="font-medium text-zinc-800 dark:text-zinc-100">{{ $invoice->praktikum->nama ?? '-' }}</span>
                </div>
            </div>
        </div>

        {{-- TABEL ALAT (READ ONLY) --}}
        @if($invoice->peminjamanAlat->count() > 0)
            <div class="mb-6 rounded-xl border border-zinc-200 bg-white dark:bg-zinc-800 dark:border-zinc-700 shadow-sm overflow-hidden">
                <div class="border-b border-zinc-200 dark:border-zinc-700 p-5">
                    <h2 class="font-semibold text-zinc-800 dark:text-zinc-100">Alat yang Diajukan</h2>
                </div>
                <table class="w-full text-sm">
                    <thead class="bg-zinc-50 dark:bg-zinc-900/50">
                        <tr class="border-b border-zinc-200 dark:border-zinc-700">
                            <th class="px-4 py-3 text-left font-medium">Nama Alat</th>
                            <th class="px-4 py-3 text-center font-medium">Jumlah</th>
                            <th class="px-4 py-3 text-center font-medium">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($invoice->peminjamanAlat as $item)
                            <tr class="border-b border-zinc-100 dark:border-zinc-700/50 last:border-0">
                                <td class="px-4 py-3">
                                    <div class="font-medium text-zinc-800 dark:text-zinc-100">{{ $item->alat->nama_alat ?? '-' }}</div>
                                    @if($item->alat?->ukuran)
                                        <div class="text-xs text-zinc-500">{{ $item->alat->ukuran->nama }}</div>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-center font-medium">{{ $item->jumlah }}</td>
                                <td class="px-4 py-3 text-center">
                                    <flux:badge :color="$item->status_color" size="sm">{{ $item->status_label }}</flux:badge>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif

        {{-- TABEL BAHAN (READ ONLY) --}}
        @if($invoice->pemakaianBahan->count() > 0)
            <div class="mb-6 rounded-xl border border-zinc-200 bg-white dark:bg-zinc-800 dark:border-zinc-700 shadow-sm overflow-hidden">
                <div class="border-b border-zinc-200 dark:border-zinc-700 p-5">
                    <h2 class="font-semibold text-zinc-800 dark:text-zinc-100">Bahan yang Diajukan</h2>
                </div>
                <table class="w-full text-sm">
                    <thead class="bg-zinc-50 dark:bg-zinc-900/50">
                        <tr class="border-b border-zinc-200 dark:border-zinc-700">
                            <th class="px-4 py-3 text-left font-medium">Nama Bahan</th>
                            <th class="px-4 py-3 text-center font-medium">Jumlah</th>
                            <th class="px-4 py-3 text-center font-medium">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($invoice->pemakaianBahan as $item)
                            <tr class="border-b border-zinc-100 dark:border-zinc-700/50 last:border-0">
                                <td class="px-4 py-3">
                                    <div class="font-medium text-zinc-800 dark:text-zinc-100">{{ $item->bahan->nama_bahan ?? '-' }}</div>
                                </td>
                                <td class="px-4 py-3 text-center font-medium">
                                    @if($item->jumlah > 0)
                                        {{ floatval($item->jumlah) }} {{ $item->bahan->satuan }}
                                    @else
                                        <span class="text-xs text-zinc-400 italic">Belum dilaporkan</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-center">
                                    <flux:badge :color="$item->status_color" size="sm">{{ $item->status_label }}</flux:badge>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif

        {{-- PANEL AKSI MAHASISWA (TOMBOL LAPOR & SELESAI) --}}
        @if($invoice->status === 'diserahkan' && (!auth()->check() || !auth()->user()->isAdmin()))
            @php
                $adaUsulanPending   = $invoice->pemakaianBahan->contains('status_perubahan', 'menunggu');
                $adaBelumDilaporkan = $invoice->pemakaianBahan
                    ->contains(fn($b) => $b->status === 'diserahkan' && (float) $b->jumlah === 0.0);
                $tombolSelesaiDisabled = $adaUsulanPending || $adaBelumDilaporkan;
            @endphp

            <div class="rounded-xl border border-blue-300 bg-blue-50 dark:border-blue-800 dark:bg-blue-900/20 p-6 shadow-sm mb-6">
                <div class="text-center mb-5">
                    <h3 class="font-bold text-lg text-blue-900 dark:text-blue-100">Aksi Peminjam</h3>
                    <p class="text-sm text-blue-800 dark:text-blue-300 mt-1">
                        Jika alat sudah dikembalikan dan bahan sudah dipakai, silakan lakukan langkah di bawah ini.
                    </p>
                </div>

                @if($adaUsulanPending)
                    <div class="mb-4 rounded-lg border border-yellow-200 bg-yellow-50 p-3 text-center text-sm text-yellow-800 dark:border-yellow-800 dark:bg-yellow-900/20 dark:text-yellow-300">
                        Usulan pemakaian bahan sedang menunggu persetujuan admin.
                    </div>
                @elseif($adaBelumDilaporkan)
                    <div class="mb-4 rounded-lg border border-yellow-200 bg-yellow-50 p-3 text-center text-sm text-yellow-800 dark:border-yellow-800 dark:bg-yellow-900/20 dark:text-yellow-300">
                        Ada bahan yang jumlah pemakaiannya belum dilaporkan.
                    </div>
                @endif

                <div class="flex flex-col sm:flex-row gap-3">
                    {{-- Tombol Lapor Bahan --}}
                    <a href="{{ route('peminjam.cek-order', $invoice->kode_invoice) }}"
                       class="flex-1 flex items-center justify-center gap-2 px-4 py-3 bg-white border border-blue-300 dark:border-blue-700 dark:bg-zinc-800 text-blue-700 dark:text-blue-400 rounded-lg hover:bg-blue-100 dark:hover:bg-zinc-700 transition font-semibold text-sm">
                        <flux:icon name="clipboard-document-list" class="w-5 h-5" />
                        Laporkan Jumlah Pemakaian
                    </a>

                    {{-- Tombol Selesaikan Peminjaman --}}
                    <form method="POST" action="{{ route('peminjam.invoice.proses') }}" class="flex-1">
                        @csrf
                        <input type="hidden" name="invoice_id" value="{{ $invoice->id }}">
                        <button type="submit"
                                @disabled($tombolSelesaiDisabled)
                                class="w-full flex items-center justify-center gap-2 px-4 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition font-semibold text-sm shadow-sm disabled:cursor-not-allowed disabled:opacity-50 disabled:hover:bg-blue-600">
                            <flux:icon name="check-circle" class="w-5 h-5" />
                            Selesaikan Peminjaman
                        </button>
                    </form>
                </div>
                <p class="text-xs text-center text-blue-700 dark:text-blue-400 mt-4">
                    *Pastikan semua bahan sudah dilaporkan sebelum menekan tombol Selesaikan.
                </p>
            </div>
        @endif

        {{-- LINK BAWAH --}}
        <div class="text-center mt-6 text-sm text-zinc-500">
            <a href="{{ route('peminjam.form') }}" class="text-blue-600 hover:underline">Buat pengajuan baru</a>
        </div>
    </div>

    {{-- AUTO REFRESH SELAMA STATUS BELUM FINAL --}}
    @if(!in_array($invoice->status, ['selesai', 'ditolak']))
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