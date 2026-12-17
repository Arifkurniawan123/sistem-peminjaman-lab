<x-layouts::app.sidebar :title="$title">

    {{-- ================= HEADER ================= --}}
    <div class="flex justify-between items-start mb-6">
        <div>
            <h1 class="text-lg font-semibold text-zinc-800 dark:text-zinc-100">{{ $title }}</h1>
            <p class="text-sm text-zinc-500 dark:text-zinc-400 mt-0.5">
                Kelola pengajuan peminjaman alat & pemakaian bahan.
            </p>
        </div>
    </div>

    {{-- ================= TAB UTAMA ================= --}}
    <div class="flex gap-2 mb-4 border-b border-zinc-200 dark:border-zinc-700">
        <a href="{{ route('admin.pengajuan', ['tab' => 'alat']) }}"
            class="px-4 py-2 text-sm font-medium border-b-2 transition
                  {{ $tab === 'alat' ? 'border-blue-600 text-blue-600 dark:text-blue-400' : 'border-transparent text-zinc-500 hover:text-zinc-700 dark:hover:text-zinc-300' }}">
            Peminjaman Alat
        </a>
        <a href="{{ route('admin.pengajuan', ['tab' => 'bahan']) }}"
            class="px-4 py-2 text-sm font-medium border-b-2 transition
                  {{ $tab === 'bahan' ? 'border-blue-600 text-blue-600 dark:text-blue-400' : 'border-transparent text-zinc-500 hover:text-zinc-700 dark:hover:text-zinc-300' }}">
            Pemakaian Bahan
        </a>
    </div>

    {{-- ================= SEARCH & FILTER ================= --}}
    <div class="flex flex-col lg:flex-row justify-between items-start lg:items-center gap-4 mb-4">
        <form method="GET" action="{{ route('admin.pengajuan') }}" class="flex w-full lg:w-auto gap-2">
            <input type="hidden" name="tab" value="{{ $tab }}">
            <input type="hidden" name="filter" value="{{ $filter }}">
            <input type="text" name="search" value="{{ $search ?? '' }}"
                placeholder="Cari Peminjam / Praktikum / Kode Invoice..."
                class="w-full sm:w-64 border border-zinc-300 dark:border-zinc-600 dark:bg-zinc-800 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 dark:text-zinc-100">
            <flux:button type="submit" variant="primary" icon="magnifying-glass">Cari</flux:button>
            @if ($search)
                <flux:button :href="route('admin.pengajuan', ['tab' => $tab, 'filter' => $filter])" variant="ghost"
                    icon="x-mark" wire:navigate>Reset</flux:button>
            @endif
        </form>

        <div class="flex flex-wrap gap-2">
            <a href="{{ route('admin.pengajuan', ['tab' => $tab, 'filter' => 'semua', 'search' => $search]) }}"
                class="px-3 py-1 rounded-full text-xs font-medium transition {{ $filter === 'semua' ? 'bg-blue-600 text-white' : 'bg-zinc-100 text-zinc-600 hover:bg-zinc-200 dark:bg-zinc-800 dark:text-zinc-400' }}">
                Semua
            </a>
            <a href="{{ route('admin.pengajuan', ['tab' => $tab, 'filter' => 'menunggu', 'search' => $search]) }}"
                class="px-3 py-1 rounded-full text-xs font-medium transition {{ $filter === 'menunggu' ? 'bg-yellow-500 text-white' : 'bg-zinc-100 text-zinc-600 hover:bg-zinc-200 dark:bg-zinc-800 dark:text-zinc-400' }}">
                Menunggu
            </a>

            @if ($tab === 'alat')
                <a href="{{ route('admin.pengajuan', ['tab' => $tab, 'filter' => 'dipinjam', 'search' => $search]) }}"
                    class="px-3 py-1 rounded-full text-xs font-medium transition {{ $filter === 'dipinjam' ? 'bg-blue-500 text-white' : 'bg-zinc-100 text-zinc-600 hover:bg-zinc-200 dark:bg-zinc-800 dark:text-zinc-400' }}">
                    Sedang Dipinjam
                </a>
            @else
                <a href="{{ route('admin.pengajuan', ['tab' => $tab, 'filter' => 'diserahkan', 'search' => $search]) }}"
                    class="px-3 py-1 rounded-full text-xs font-medium transition {{ $filter === 'diserahkan' ? 'bg-green-500 text-white' : 'bg-zinc-100 text-zinc-600 hover:bg-zinc-200 dark:bg-zinc-800 dark:text-zinc-400' }}">
                    Sudah Diserahkan
                </a>
            @endif

            <a href="{{ route('admin.pengajuan', ['tab' => $tab, 'filter' => 'selesai', 'search' => $search]) }}"
                class="px-3 py-1 rounded-full text-xs font-medium transition {{ $filter === 'selesai' ? 'bg-zinc-600 text-white' : 'bg-zinc-100 text-zinc-600 hover:bg-zinc-200 dark:bg-zinc-800 dark:text-zinc-400' }}">
                Selesai
            </a>
        </div>
    </div>

    {{-- 
        STATE ALPINE: 
        - openRow = ID baris yang sedang dibuka modalnya
        - modalData = Menyimpan data baris (alat/bahan) untuk ditampilkan di Modal
    --}}
    <div class="rounded-lg border border-zinc-200 dark:border-zinc-700 bg-white dark:bg-zinc-900 overflow-x-auto"
        x-data="{
            openRow: null,
            modalType: '{{ $tab }}',
            modalData: null
        }">

        @if ($tab === 'alat')
            {{-- =======================================
                 TABEL PEMINJAMAN ALAT
            ======================================== --}}
            <table class="w-full text-sm">
                <thead class="bg-zinc-50 dark:bg-zinc-900/50">
                    <tr class="border-b border-zinc-200 dark:border-zinc-700">
                        <th class="px-4 py-3 text-left font-medium text-zinc-600 dark:text-zinc-400" style="width: 3%;">
                            No</th>
                        <th class="px-4 py-3 text-left font-medium text-zinc-600 dark:text-zinc-400"
                            style="width: 11%;">Invoice</th>
                        <th class="px-4 py-3 text-left font-medium text-zinc-600 dark:text-zinc-400"
                            style="width: 13%;">Peminjam</th>
                        <th class="px-4 py-3 text-left font-medium text-zinc-600 dark:text-zinc-400" style="width: 9%;">
                            Praktikum</th>
                        <th class="px-4 py-3 text-left font-medium text-zinc-600 dark:text-zinc-400"
                            style="width: 14%;">Alat</th>
                        <th class="px-4 py-3 text-center font-medium text-zinc-600 dark:text-zinc-400"
                            style="width: 5%;">Jumlah</th>
                        <th class="px-4 py-3 text-center font-medium text-zinc-600 dark:text-zinc-400"
                            style="width: 7%;">Kembali</th>
                        <th class="px-4 py-3 text-left font-medium text-zinc-600 dark:text-zinc-400" style="width: 9%;">
                            Tgl Pinjam</th>
                        {{-- ⬅️ KOLOM KETERANGAN BARU --}}
                        <th class="px-4 py-3 text-left font-medium text-zinc-600 dark:text-zinc-400"
                            style="width: 12%;">Keterangan</th>
                        <th class="px-4 py-3 text-left font-medium text-zinc-600 dark:text-zinc-400" style="width: 9%;">
                            Status</th>
                        <th class="px-4 py-3 text-center font-medium text-zinc-600 dark:text-zinc-400"
                            style="width: 8%;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($data as $i => $p)
                        <tr
                            class="border-b border-zinc-100 dark:border-zinc-700/50 hover:bg-zinc-50 dark:hover:bg-zinc-800/50">
                            <td class="px-4 py-3 text-zinc-500">{{ $data->firstItem() + $i }}</td>
                            <td class="px-4 py-3 text-xs font-mono text-zinc-700 dark:text-zinc-300">
                                {{ $p->invoice->kode_invoice ?? '-' }}
                            </td>
                            <td class="px-4 py-3">
                                <div class="font-medium text-zinc-800 dark:text-zinc-100">
                                    {{ $p->peminjam->nama ?? '-' }}</div>
                                <div class="text-xs text-zinc-500">{{ $p->peminjam->identitas ?? '-' }}</div>
                            </td>
                            <td class="px-4 py-3 text-zinc-600 dark:text-zinc-400">{{ $p->praktikum?->nama ?? '-' }}
                            </td>
                            <td class="px-4 py-3 text-zinc-700 dark:text-zinc-300">
                                <div class="font-medium">{{ $p->alat->nama_alat ?? '-' }}</div>
                                <div class="text-xs text-zinc-500">
                                    @php
                                        $detail = [];
                                        if (optional($p->alat->ukuran)->nama) {
                                            $detail[] = $p->alat->ukuran->nama;
                                        }
                                        if ($p->alat->satuan) {
                                            $detail[] = $p->alat->satuan;
                                        }
                                    @endphp
                                    {{ $detail ? implode(' · ', $detail) : '-' }}
                                </div>
                            </td>
                            <td class="px-4 py-3 text-center text-zinc-700 dark:text-zinc-300">{{ $p->jumlah }}</td>
                            <td class="px-4 py-3 text-center text-zinc-700 dark:text-zinc-300">
                                @php
                                    $belumGanti = $p->jumlahBelumDiganti();
                                    $sudahKembali = $p->status === 'dikembalikan' ? $p->jumlah : $p->jumlah_kembali;
                                    $kembaliBaik = max(0, $sudahKembali - $belumGanti);
                                @endphp
                                {{ $kembaliBaik }} / {{ $p->jumlah }}
                                @if ($belumGanti > 0)
                                    <div class="text-[10px] font-semibold text-red-600 dark:text-red-400">
                                        {{ $belumGanti }} rusak
                                    </div>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-zinc-600 dark:text-zinc-400">
                                {{ $p->tanggal_pinjam?->format('d M Y') ?? '-' }}
                            </td>
                            {{-- ⬅️ ISI KOLOM KETERANGAN --}}
                            <td class="px-4 py-3 text-zinc-600 dark:text-zinc-400 text-xs">
                                @if ($p->keterangan)
                                    <span class="italic text-blue-600 dark:text-blue-400">"{{ $p->keterangan }}"</span>
                                @else
                                    <span class="text-zinc-400">-</span>
                                @endif
                            </td>
                            <td class="px-4 py-3">
                                <flux:badge :color="$p->status_color" size="sm">{{ $p->status_label }}
                                </flux:badge>
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex justify-center items-center">
                                    @if ($p->isMenunggu())
                                        <button
                                            @click="openRow = {{ $p->id }}; modalType = 'alat'; modalData = {!! str_replace(
                                                '"',
                                                "'",
                                                json_encode([
                                                    'id' => $p->id,
                                                    'invoice_id' => $p->invoice_id,
                                                    'nama_alat' => $p->alat->nama_alat ?? '-',
                                                    'jumlah' => $p->jumlah,
                                                    'stok' => $p->alat->stok ?? 0,
                                                    'satuan' => $p->alat->satuan ?? '',
                                                ]),
                                            ) !!}"
                                            class="px-3 py-1 bg-blue-600 text-white text-xs font-semibold rounded hover:bg-blue-700">
                                            Proses
                                        </button>
                                    @elseif($p->isAktif())
                                        <form method="POST"
                                            action="{{ route('admin.pengajuan.alat.kembali', $p->id) }}"
                                            id="form-kembali-{{ $p->id }}"
                                            class="flex items-center gap-1 flex-wrap justify-center">
                                            @csrf
                                            <input type="number" name="jumlah_kembali"
                                                value="{{ $p->sisaBelumKembali() }}" min="1"
                                                max="{{ $p->sisaBelumKembali() }}"
                                                class="w-10 border border-zinc-300 dark:border-zinc-600 dark:bg-zinc-800 rounded-lg px-1 py-1 text-xs focus:outline-none focus:ring-2 focus:ring-green-500 dark:text-zinc-100"
                                                title="Jumlah yang dikembalikan">
                                            <select name="kondisi_kembali" required
                                                class="border border-zinc-300 dark:border-zinc-600 dark:bg-zinc-800 rounded-lg px-1 py-1 text-xs focus:outline-none focus:ring-2 focus:ring-green-500 dark:text-zinc-100">
                                                <option value="baik">Baik</option>
                                                <option value="rusak">Rusak</option>
                                            </select>
                                            <button type="button"
                                                onclick="konfirmasiAksi('form-kembali-{{ $p->id }}', 'Kembalikan Alat?', 'Pastikan kondisi dan jumlah yang diisi sudah sesuai.', 'Ya, Kembalikan!', '#16a34a')"
                                                class="inline-flex items-center px-2 py-1 rounded-lg bg-green-600 hover:bg-green-700 text-white text-xs font-medium"
                                                title="Kembalikan">✓</button>
                                        </form>
                                    @elseif($p->isSelesai())
                                        <form method="POST"
                                            action="{{ route('admin.pengajuan.alat.hapus', $p->id) }}"
                                            id="form-hapus-alat-{{ $p->id }}">
                                            @csrf
                                            <button type="button"
                                                onclick="konfirmasiAksi('form-hapus-alat-{{ $p->id }}', 'Hapus Data?', 'Data akan dihapus dari daftar.', 'Ya, Hapus!', '#dc2626')"
                                                class="inline-flex items-center justify-center p-1.5 bg-red-500 hover:bg-red-600 text-white rounded"
                                                title="Hapus">
                                                <flux:icon name="trash" class="w-4 h-4" />
                                            </button>
                                        </form>
                                    @else
                                        <span class="text-xs text-zinc-400">—</span>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="11" class="px-4 py-12 text-center text-zinc-400">
                                @if ($search)
                                    Tidak ada pengajuan yang cocok dengan pencarian "{{ $search }}".
                                @else
                                    Belum ada data pengajuan
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        @else
            {{-- =======================================
                 TABEL PEMAKAIAN BAHAN
            ======================================== --}}
            <table class="w-full text-sm">
                <thead class="bg-zinc-50 dark:bg-zinc-900/50">
                    <tr class="border-b border-zinc-200 dark:border-zinc-700">
                        <th class="px-4 py-3 text-left font-medium text-zinc-600 dark:text-zinc-400"
                            style="width: 3%;">No</th>
                        <th class="px-4 py-3 text-left font-medium text-zinc-600 dark:text-zinc-400"
                            style="width: 11%;">Invoice</th>
                        <th class="px-4 py-3 text-left font-medium text-zinc-600 dark:text-zinc-400"
                            style="width: 13%;">Peminjam</th>
                        <th class="px-4 py-3 text-left font-medium text-zinc-600 dark:text-zinc-400"
                            style="width: 9%;">Praktikum</th>
                        <th class="px-4 py-3 text-left font-medium text-zinc-600 dark:text-zinc-400"
                            style="width: 15%;">Bahan & Sisa Gudang</th>
                        <th class="px-4 py-3 text-center font-medium text-zinc-600 dark:text-zinc-400"
                            style="width: 9%;">Jumlah Pemakaian</th>
                        {{-- ⬅️ KOLOM KETERANGAN BARU --}}
                        <th class="px-4 py-3 text-left font-medium text-zinc-600 dark:text-zinc-400"
                            style="width: 12%;">Keterangan</th>
                        <th class="px-4 py-3 text-left font-medium text-zinc-600 dark:text-zinc-400"
                            style="width: 9%;">Status</th>
                        <th class="px-4 py-3 text-center font-medium text-zinc-600 dark:text-zinc-400"
                            style="width: 9%;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($data as $i => $p)
                        <tr
                            class="border-b border-zinc-100 dark:border-zinc-700/50 hover:bg-zinc-50 dark:hover:bg-zinc-800/50">
                            <td class="px-4 py-3 text-zinc-500">{{ $data->firstItem() + $i }}</td>
                            <td class="px-4 py-3 text-xs font-mono text-zinc-700 dark:text-zinc-300">
                                {{ $p->invoice->kode_invoice ?? '-' }}
                            </td>
                            <td class="px-4 py-3">
                                <div class="font-medium text-zinc-800 dark:text-zinc-100">
                                    {{ $p->peminjam->nama ?? '-' }}</div>
                                <div class="text-xs text-zinc-500">{{ $p->peminjam->identitas ?? '-' }}</div>
                            </td>
                            <td class="px-4 py-3 text-zinc-600 dark:text-zinc-400">{{ $p->praktikum?->nama ?? '-' }}
                            </td>
                            <td class="px-4 py-3">
                                <div class="font-medium text-zinc-800 dark:text-zinc-100">
                                    {{ $p->bahan->nama_bahan ?? '-' }}</div>
                                @if ($p->bahan)
                                    <div class="text-xs text-zinc-500 mt-1 space-y-0.5">
                                        <div class="font-semibold text-zinc-700 dark:text-zinc-300">Total:
                                            {{ floatval($p->bahan->total_stok) }} {{ $p->bahan->satuan }}</div>
                                        @if ($p->bahan->stok_botol > 0)
                                            <div>{{ floatval($p->bahan->stok_botol) }} botol tertutup</div>
                                        @endif
                                        @if ($p->bahan->stok > 0)
                                            <div
                                                class="{{ $p->bahan->stok <= 5 ? 'text-red-600 font-semibold' : '' }}">
                                                Sisa botol: {{ floatval($p->bahan->stok) }} {{ $p->bahan->satuan }}
                                            </div>
                                        @endif
                                    </div>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-center">
                                <div class="font-bold text-zinc-800 dark:text-zinc-100 text-base">
                                    @if ($p->jumlah > 0)
                                        {{ floatval($p->jumlah) }} {{ $p->bahan->satuan ?? '' }}
                                    @else
                                        <span class="text-xs text-yellow-600 font-normal italic">Belum
                                            dilaporkan</span>
                                    @endif
                                </div>
                            </td>
                            {{-- ⬅️ ISI KOLOM KETERANGAN --}}
                            <td class="px-4 py-3 text-zinc-600 dark:text-zinc-400 text-xs">
                                @if ($p->keterangan)
                                    <span
                                        class="italic text-blue-600 dark:text-blue-400">"{{ $p->keterangan }}"</span>
                                @else
                                    <span class="text-zinc-400">-</span>
                                @endif
                            </td>
                            <td class="px-4 py-3">
                                @php $bahanSelesai = $p->status === 'diserahkan' && $p->invoice?->status === 'selesai'; @endphp
                                <flux:badge :color="$bahanSelesai ? 'zinc' : $p->status_color" size="sm">
                                    {{ $bahanSelesai ? 'Selesai' : $p->status_label }}
                                </flux:badge>
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex justify-center items-center gap-2">
                                    @php
                                        $invoiceFinal = in_array($p->invoice?->status, ['selesai', 'ditolak']);
                                        $bisaProses =
                                            !$invoiceFinal &&
                                            ($p->isMenunggu() ||
                                                $p->isDiserahkan() ||
                                                $p->status_perubahan === 'menunggu');
                                    @endphp
                                    @if ($bisaProses)
                                        <button
                                            @click="openRow = {{ $p->id }}; modalType = 'bahan'; modalData = {!! str_replace(
                                                '"',
                                                "'",
                                                json_encode([
                                                    'id' => $p->id,
                                                    'invoice_id' => $p->invoice_id,
                                                    'nama_bahan' => $p->bahan->nama_bahan ?? '-',
                                                    'jumlah' => floatval($p->jumlah),
                                                    'jumlah_usulan' => floatval($p->jumlah_usulan),
                                                    'status' => $p->status,
                                                    'status_perubahan' => $p->status_perubahan,
                                                    'satuan' => $p->bahan->satuan ?? '',
                                                ]),
                                            ) !!}"
                                            class="px-3 py-1 bg-blue-600 text-white text-xs font-semibold rounded hover:bg-blue-700">
                                            Proses
                                        </button>
                                    @elseif($p->isDitolak())
                                        <span
                                            class="text-xs font-semibold text-red-500 bg-red-50 dark:bg-red-900/20 px-2 py-1 rounded">Ditolak</span>
                                        <form method="POST"
                                            action="{{ route('admin.pengajuan.bahan.hapus', $p->id) }}"
                                            id="form-hapus-bahan-{{ $p->id }}">
                                            @csrf
                                            <button type="button"
                                                onclick="konfirmasiAksi('form-hapus-bahan-{{ $p->id }}', 'Hapus Data?', 'Data akan dihapus dari daftar.', 'Ya, Hapus!', '#dc2626')"
                                                class="inline-flex items-center justify-center p-1.5 bg-red-500 hover:bg-red-600 text-white rounded"
                                                title="Hapus">
                                                <flux:icon name="trash" class="w-4 h-4" />
                                            </button>
                                        </form>
                                    @elseif($p->isDiserahkan() && $p->invoice?->status === 'selesai')
                                        <form method="POST"
                                            action="{{ route('admin.pengajuan.bahan.hapus', $p->id) }}"
                                            id="form-hapus-bahan-{{ $p->id }}">
                                            @csrf
                                            <button type="button"
                                                onclick="konfirmasiAksi('form-hapus-bahan-{{ $p->id }}', 'Hapus Data?', 'Data akan dihapus dari daftar.', 'Ya, Hapus!', '#dc2626')"
                                                class="inline-flex items-center justify-center p-1.5 bg-red-500 hover:bg-red-600 text-white rounded"
                                                title="Hapus">
                                                <flux:icon name="trash" class="w-4 h-4" />
                                            </button>
                                        </form>
                                    @else
                                        <span class="text-xs text-zinc-400">—</span>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="px-4 py-12 text-center text-zinc-400">
                                @if ($search)
                                    Tidak ada pengajuan yang cocok dengan pencarian "{{ $search }}".
                                @else
                                    Belum ada data pengajuan
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        @endif

        {{-- ================= FOOTER & PAGINATION ================= --}}
        <div
            class="px-4 py-3 border-t border-zinc-200 dark:border-zinc-700 flex flex-col sm:flex-row justify-between items-center gap-4">
            <div class="text-xs text-zinc-500 dark:text-zinc-400">
                Menampilkan {{ $data->firstItem() ?? 0 }} - {{ $data->lastItem() ?? 0 }} dari {{ $data->total() }}
                data
            </div>
            <div class="[&_p]:hidden [&_div.hidden]:flex">
                {{ $data->links() }}
            </div>
        </div>

        {{-- ========================================================= --}}
        {{-- MODAL POPUP (Menggunakan Alpine.js x-show)                --}}
        {{-- ========================================================= --}}
        <div x-show="openRow !== null" style="display: none;"
            class="fixed inset-0 z-50 flex items-center justify-center p-4"
            x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0">

            <div class="absolute inset-0 bg-black/50 backdrop-blur-sm" @click="openRow = null"></div>

            <div class="relative w-full max-w-2xl bg-white dark:bg-zinc-900 rounded-xl shadow-2xl overflow-hidden border border-zinc-200 dark:border-zinc-700"
                x-transition:enter="transition ease-out duration-300"
                x-transition:enter-start="opacity-0 translate-y-4 scale-95"
                x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                x-transition:leave="transition ease-in duration-200"
                x-transition:leave-start="opacity-100 translate-y-0 scale-100"
                x-transition:leave-end="opacity-0 translate-y-4 scale-95">

                <div
                    class="px-5 py-4 border-b border-zinc-200 dark:border-zinc-700 flex justify-between items-center bg-zinc-50 dark:bg-zinc-800/50">
                    <h3 class="text-lg font-bold text-zinc-800 dark:text-zinc-100">Proses Pengajuan</h3>
                    <button @click="openRow = null" class="text-zinc-400 hover:text-red-500 transition">
                        <flux:icon name="x-mark" class="w-5 h-5" />
                    </button>
                </div>

                <div class="p-5">
                    {{-- ================= MODAL UNTUK ALAT ================= --}}
                    <template x-if="modalType === 'alat' && modalData !== null">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div class="rounded-lg border border-zinc-200 dark:border-zinc-700 p-4">
                                <h4 class="font-bold mb-3 text-sm">Koreksi Jumlah (Admin)</h4>
                                <form method="POST"
                                    :action="'/admin/pengajuan/' + modalData.invoice_id + '/update-jumlah'"
                                    :id="'form-jumlah-alat-' + modalData.id">
                                    @csrf
                                    <div class="flex items-center gap-2">
                                        <input type="hidden" name="alat[0][id]" :value="modalData.id">
                                        <input type="number" name="alat[0][jumlah]" :value="modalData.jumlah"
                                            min="1" required
                                            class="w-24 border rounded px-2 py-1 text-sm dark:bg-zinc-800 dark:text-zinc-100">
                                        <flux:button type="button" size="sm" variant="primary"
                                            @click="konfirmasiAksi('form-jumlah-alat-' + modalData.id, 'Simpan Perubahan?', 'Pastikan jumlah yang dimasukkan sudah benar.', 'Ya, Simpan!', '#2563eb')">
                                            Simpan
                                        </flux:button>
                                    </div>
                                </form>
                            </div>

                            <div class="rounded-lg border border-zinc-200 dark:border-zinc-700 p-4">
                                <h4 class="font-bold mb-3 text-sm">Aksi Pengajuan (Alat)</h4>
                                <div class="flex gap-2">
                                    <template
                                        x-if="modalData.stok >= parseInt(document.querySelector(`#form-jumlah-alat-${modalData.id} input[name='alat[0][jumlah]']`)?.value || modalData.jumlah)">
                                        <form method="POST"
                                            :action="'/admin/pengajuan/alat/' + modalData.id + '/setujui'"
                                            :id="'form-setujui-alat-' + modalData.id" class="flex-1">
                                            @csrf
                                            <flux:button type="button" variant="primary" icon="check"
                                                class="w-full bg-green-600 hover:bg-green-700"
                                                @click="konfirmasiAksi('form-setujui-alat-' + modalData.id, 'Setujui Peminjaman?', 'Stok akan berkurang setelah disetujui.', 'Ya, Setujui!', '#16a34a')">
                                                Setujui
                                            </flux:button>
                                        </form>
                                    </template>
                                    <template
                                        x-if="modalData.stok < parseInt(document.querySelector(`#form-jumlah-alat-${modalData.id} input[name='alat[0][jumlah]']`)?.value || modalData.jumlah)">
                                        <flux:button type="button" variant="primary" icon="x-circle"
                                            class="w-full bg-zinc-400 dark:bg-zinc-600 cursor-not-allowed opacity-70 flex-1"
                                            title="Stok tidak cukup">
                                            Stok Kurang (<span x-text="modalData.stok"></span>)
                                        </flux:button>
                                    </template>

                                    <form method="POST" :action="'/admin/pengajuan/alat/' + modalData.id + '/tolak'"
                                        :id="'form-tolak-alat-' + modalData.id" class="flex-1">
                                        @csrf
                                        <flux:button type="button" variant="danger" icon="x-mark" class="w-full"
                                            @click="konfirmasiAksi('form-tolak-alat-' + modalData.id, 'Tolak Pengajuan?', 'Pengajuan ini tidak akan diproses lebih lanjut.', 'Ya, Tolak!', '#dc2626')">
                                            Tolak
                                        </flux:button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </template>

                    {{-- ================= MODAL UNTUK BAHAN ================= --}}
                    <template x-if="modalType === 'bahan' && modalData !== null">
                        <div class="grid grid-cols-1 gap-4">
                            <template x-if="modalData.status_perubahan === 'menunggu'">
                                <div
                                    class="rounded-lg border border-yellow-300 bg-yellow-50 dark:bg-yellow-900/20 dark:border-yellow-700/50 p-4">
                                    <h4 class="font-bold text-yellow-800 dark:text-yellow-400 mb-2">
                                        Mahasiswa Mengusulkan Perubahan: <b x-text="modalData.jumlah_usulan"></b> <span
                                            x-text="modalData.satuan"></span>
                                    </h4>
                                    <div class="flex gap-2 mt-3">
                                        <form method="POST" action="{{ route('admin.pengajuan.proses-usulan') }}"
                                            :id="'form-setujui-usulan-' + modalData.id" class="flex-1">
                                            @csrf
                                            <input type="hidden" name="invoice_id" :value="modalData.invoice_id">
                                            <input type="hidden" name="action" value="setujui">
                                            <input type="hidden" name="approve_bahan_id" :value="modalData.id">
                                            <flux:button type="button" size="sm" variant="primary"
                                                icon="check" class="w-full"
                                                @click="konfirmasiAksi('form-setujui-usulan-' + modalData.id, 'Setujui Usulan?', 'Stok akan dipotong sesuai usulan mahasiswa.', 'Ya, Setujui!', '#16a34a')">
                                                Setujui Usulan
                                            </flux:button>
                                        </form>
                                        <form method="POST" action="{{ route('admin.pengajuan.proses-usulan') }}"
                                            :id="'form-tolak-usulan-' + modalData.id" class="flex-1">
                                            @csrf
                                            <input type="hidden" name="invoice_id" :value="modalData.invoice_id">
                                            <input type="hidden" name="action" value="tolak">
                                            <input type="hidden" name="reject_bahan_id" :value="modalData.id">
                                            <flux:button type="button" size="sm" variant="danger"
                                                icon="x-mark" class="w-full"
                                                @click="konfirmasiAksi('form-tolak-usulan-' + modalData.id, 'Tolak Usulan?', 'Jumlah pemakaian akan tetap menggunakan data sebelumnya.', 'Ya, Tolak!', '#dc2626')">
                                                Tolak Usulan
                                            </flux:button>
                                        </form>
                                    </div>
                                </div>
                            </template>

                            <div class="grid grid-cols-1 gap-4"
                                :class="modalData.status === 'menunggu' ? 'md:grid-cols-2' : ''"
                                x-show="modalData.status === 'menunggu' || modalData.status === 'diserahkan' || modalData.status_perubahan === 'menunggu'">
                                <div class="rounded-lg border border-zinc-200 dark:border-zinc-700 p-4">
                                    <h4 class="font-bold mb-3 text-sm">Koreksi Jumlah (Admin)</h4>
                                    <form method="POST"
                                        :action="'/admin/pengajuan/' + modalData.invoice_id + '/update-jumlah'"
                                        :id="'form-jumlah-bahan-' + modalData.id">
                                        @csrf
                                        <div class="flex items-center gap-2">
                                            <input type="hidden" name="bahan[0][id]" :value="modalData.id">
                                            <input type="number" step="any" name="bahan[0][jumlah]"
                                                :value="modalData.jumlah_usulan || modalData.jumlah" min="0"
                                                required
                                                class="w-24 border rounded px-2 py-1 text-sm dark:bg-zinc-800 dark:text-zinc-100">
                                            <span class="text-xs text-zinc-500" x-text="modalData.satuan"></span>
                                            <flux:button type="button" size="sm" variant="primary"
                                                @click="konfirmasiAksi('form-jumlah-bahan-' + modalData.id,
                                                    'Simpan Perubahan?',
                                                    modalData.status_perubahan === 'menunggu'
                                                        ? 'Jumlah usulan akan disimpan & usulan ditutup.'
                                                        : 'Pastikan jumlah yang dimasukkan sudah benar.',
                                                    'Ya, Simpan!', '#2563eb')">
                                                Simpan
                                            </flux:button>
                                        </div>
                                    </form>
                                </div>

                                <div class="rounded-lg border border-zinc-200 dark:border-zinc-700 p-4"
                                    x-show="modalData.status === 'menunggu'">
                                    <h4 class="font-bold mb-3 text-sm">Aksi Pengajuan (Bahan)</h4>
                                    <div class="flex gap-2">
                                        <form method="POST"
                                            :action="'/admin/pengajuan/bahan/' + modalData.id + '/setujui'"
                                            :id="'form-setujui-bahan-' + modalData.id" class="flex-1">
                                            @csrf
                                            <flux:button type="button" variant="primary" icon="check"
                                                class="w-full bg-green-600 hover:bg-green-700"
                                                @click="konfirmasiAksi('form-setujui-bahan-' + modalData.id, 'Setujui Pemakaian?', 'Bahan ini akan ditandai sebagai diserahkan.', 'Ya, Setujui!', '#16a34a')">
                                                Setujui
                                            </flux:button>
                                        </form>
                                        <form method="POST"
                                            :action="'/admin/pengajuan/bahan/' + modalData.id + '/tolak'"
                                            :id="'form-tolak-bahan-' + modalData.id" class="flex-1">
                                            @csrf
                                            <flux:button type="button" variant="danger" icon="x-mark"
                                                class="w-full"
                                                @click="konfirmasiAksi('form-tolak-bahan-' + modalData.id, 'Tolak Pemakaian?', 'Pengajuan ini tidak akan diproses lebih lanjut.', 'Ya, Tolak!', '#dc2626')">
                                                Tolak
                                            </flux:button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </template>
                </div>
            </div>
        </div>

    </div>

    <script>
        function konfirmasiAksi(formId, title, text, confirmButtonText, confirmColor) {
            Swal.fire({
                title: title,
                text: text,
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: confirmColor || '#2563eb',
                cancelButtonColor: '#71717a',
                confirmButtonText: confirmButtonText || 'Ya, Lanjutkan!',
                cancelButtonText: 'Batal',
                background: document.documentElement.classList.contains('dark') ? '#18181b' : '#ffffff',
                color: document.documentElement.classList.contains('dark') ? '#f4f4f5' : '#18181b',
                customClass: {
                    popup: 'rounded-xl shadow-lg border border-zinc-200 dark:border-zinc-700'
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById(formId).submit();
                }
            });
        }
    </script>

    {{-- AUTO REFRESH HALAMAN TIAP 30 DETIK --}}
    <script>
        setInterval(() => {
            // skip kalau modal sedang terbuka atau tab tidak aktif
            if (document.hidden) return;

            const modalTerbuka = document.querySelector('[x-data]')?._x_dataStack?.[0]?.openRow;
            if (modalTerbuka) return;

            window.location.reload();
        }, 30000);
    </script>

</x-layouts::app.sidebar>
