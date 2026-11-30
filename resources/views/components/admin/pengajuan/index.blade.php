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

    {{-- ================= FLASH ================= --}}
    @if (session('success'))
        <div
            class="mb-4 p-3 rounded-lg bg-green-100 text-green-700 dark:bg-green-900/30 dark:text-green-400 border border-green-300 dark:border-green-800">
            {{ session('success') }}
        </div>
    @endif
    @if (session('error'))
        <div
            class="mb-4 p-3 rounded-lg bg-red-100 text-red-700 dark:bg-red-900/30 dark:text-red-400 border border-red-300 dark:border-red-800">
            {{ session('error') }}
        </div>
    @endif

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
            <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Cari Peminjam / Praktikum / Kode Invoice..."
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

    {{-- ================= TABEL ================= --}}
    <div class="rounded-lg border border-zinc-200 dark:border-zinc-700 bg-white dark:bg-zinc-900 overflow-x-auto"
        x-data="{ openRow: null }">

        @if ($tab === 'alat')
            {{-- TABEL PEMINJAMAN ALAT --}}
            <table class="w-full text-sm">
                <thead class="bg-zinc-50 dark:bg-zinc-900/50">
                    <tr class="border-b border-zinc-200 dark:border-zinc-700">
                        <th class="px-4 py-3 text-left font-medium text-zinc-600 dark:text-zinc-400" style="width: 4%;">
                            No</th>
                        <th class="px-4 py-3 text-left font-medium text-zinc-600 dark:text-zinc-400"
                            style="width: 11%;">Invoice</th>
                        <th class="px-4 py-3 text-left font-medium text-zinc-600 dark:text-zinc-400"
                            style="width: 15%;">Peminjam</th>
                        <th class="px-4 py-3 text-left font-medium text-zinc-600 dark:text-zinc-400"
                            style="width: 11%;">Praktikum</th>
                        <th class="px-4 py-3 text-left font-medium text-zinc-600 dark:text-zinc-400"
                            style="width: 18%;">Alat</th>
                        <th class="px-4 py-3 text-center font-medium text-zinc-600 dark:text-zinc-400"
                            style="width: 6%;">Jumlah</th>
                        <th class="px-4 py-3 text-center font-medium text-zinc-600 dark:text-zinc-400"
                            style="width: 7%;">Kembali</th>
                        <th class="px-4 py-3 text-left font-medium text-zinc-600 dark:text-zinc-400"
                            style="width: 10%;">Tgl Pinjam</th>
                        <th class="px-4 py-3 text-left font-medium text-zinc-600 dark:text-zinc-400"
                            style="width: 11%;">Status</th>
                        <th class="px-4 py-3 text-center font-medium text-zinc-600 dark:text-zinc-400"
                            style="width: 18%;">Aksi</th>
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
                                    // Alat rusak yang belum diganti tidak dihitung sebagai "kembali"
                                    $belumGanti   = $p->jumlahBelumDiganti();
                                    $sudahKembali = $p->status === 'dikembalikan' ? $p->jumlah : $p->jumlah_kembali;
                                    $kembaliBaik  = max(0, $sudahKembali - $belumGanti);
                                @endphp
                                {{ $kembaliBaik }} / {{ $p->jumlah }}
                                @if ($belumGanti > 0)
                                    <div class="text-[10px] font-semibold text-red-600 dark:text-red-400">
                                        {{ $belumGanti }} rusak belum diganti
                                    </div>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-zinc-600 dark:text-zinc-400">
                                {{ $p->tanggal_pinjam?->format('d M Y') ?? '-' }}</td>
                            <td class="px-4 py-3">
                                <flux:badge :color="$p->status_color" size="sm">{{ $p->status_label }}
                                </flux:badge>
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex justify-center">
                                    {{-- TOMBOL PROSES --}}
                                    @if ($p->isMenunggu())
                                        <button
                                            @click="openRow = (openRow === {{ $p->id }} ? null : {{ $p->id }})"
                                            class="px-3 py-1 bg-blue-600 text-white text-xs font-semibold rounded hover:bg-blue-700">
                                            Proses / Detail
                                        </button>
                                    @elseif($p->isAktif())
                                        <form method="POST"
                                            action="{{ route('admin.pengajuan.alat.kembali', $p->id) }}"
                                            class="flex items-center gap-1 flex-wrap justify-center">
                                            @csrf
                                            <input type="number" name="jumlah_kembali"
                                                value="{{ $p->sisaBelumKembali() }}" min="1"
                                                max="{{ $p->sisaBelumKembali() }}"
                                                class="w-12 border border-zinc-300 dark:border-zinc-600 dark:bg-zinc-800 rounded-lg px-1 py-1 text-xs focus:outline-none focus:ring-2 focus:ring-green-500 dark:text-zinc-100"
                                                title="Jumlah yang dikembalikan">
                                            <select name="kondisi_kembali" required
                                                class="border border-zinc-300 dark:border-zinc-600 dark:bg-zinc-800 rounded-lg px-1 py-1 text-xs focus:outline-none focus:ring-2 focus:ring-green-500 dark:text-zinc-100">
                                                <option value="baik">Baik</option>
                                                <option value="rusak">Rusak</option>
                                            </select>
                                            <button type="submit"
                                                class="inline-flex items-center px-2 py-1 rounded-lg bg-green-600 hover:bg-green-700 text-white text-xs font-medium"
                                                title="Kembalikan">✓</button>
                                        </form>
                                    @else
                                        {{-- Ditolak / Sudah Dikembalikan: statusnya sudah ada di kolom Status --}}
                                        <span class="text-xs text-zinc-400">—</span>
                                    @endif
                                </div>
                            </td>
                        </tr>

                        {{-- ROW EXPANDED (FORM PROSES) --}}
                        @if ($p->isMenunggu())
                            <tr x-show="openRow === {{ $p->id }}" x-collapse
                                class="bg-zinc-50 dark:bg-zinc-800/30">
                                <td colspan="10" class="p-4 border-b border-zinc-200 dark:border-zinc-700">
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                                        {{-- FORM EDIT JUMLAH --}}
                                        <div
                                            class="rounded-lg border border-zinc-200 dark:border-zinc-700 p-4 bg-white dark:bg-zinc-900">
                                            <h4 class="font-bold mb-3 text-sm">Koreksi Jumlah (Admin)</h4>
                                            <form method="POST"
                                                action="{{ route('admin.pengajuan.update-jumlah', $p->invoice_id) }}">
                                                @csrf
                                                <div class="flex items-center gap-2">
                                                    <input type="hidden" name="alat[0][id]"
                                                        value="{{ $p->id }}">
                                                    <input type="number" name="alat[0][jumlah]"
                                                        value="{{ $p->jumlah }}" min="1"
                                                        required
                                                        class="w-24 border rounded px-2 py-1 text-sm dark:bg-zinc-800 dark:text-zinc-100">
                                                    <flux:button type="submit" size="sm" variant="primary">
                                                        Simpan Jumlah</flux:button>
                                                </div>
                                            </form>
                                        </div>

                                        {{-- TOMBOL SETUJUI / TOLAK PER-ITEM --}}
                                        <div
                                            class="rounded-lg border border-zinc-200 dark:border-zinc-700 p-4 bg-white dark:bg-zinc-900">
                                            <h4 class="font-bold mb-3 text-sm">Aksi Pengajuan (Alat)</h4>
                                            <div class="flex gap-2">
                                                {{-- ⬅️ CEK STOK DISINI --}}
                                                @if ($p->alat->stok >= $p->jumlah)
                                                    <form method="POST"
                                                        action="{{ route('admin.pengajuan.alat.setujui', $p->id) }}"
                                                        class="flex-1">
                                                        @csrf
                                                        <flux:button type="submit" variant="primary" icon="check"
                                                            class="w-full bg-green-600 hover:bg-green-700"
                                                            onclick="return confirm('Setujui peminjaman alat ini? Stok akan berkurang.')">
                                                            Setujui</flux:button>
                                                    </form>
                                                @else
                                                    <flux:button type="button" variant="primary" icon="x-circle"
                                                        class="w-full bg-zinc-400 dark:bg-zinc-600 cursor-not-allowed opacity-70"
                                                        title="Stok tidak cukup. Sisa stok saat ini: {{ $p->alat->stok }}">
                                                        Stok Kurang ({{ $p->alat->stok }})
                                                    </flux:button>
                                                @endif
                                                
                                                <form method="POST"
                                                    action="{{ route('admin.pengajuan.alat.tolak', $p->id) }}"
                                                    class="flex-1">
                                                    @csrf
                                                    <flux:button type="submit" variant="danger" icon="x-mark"
                                                        class="w-full"
                                                        onclick="return confirm('Tolak peminjaman alat ini?')">Tolak
                                                    </flux:button>
                                                </form>
                                            </div>
                                        </div>

                                    </div>
                                </td>
                            </tr>
                        @endif
                    @empty
                        <tr>
                            <td colspan="10" class="px-4 py-12 text-center text-zinc-400">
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
            {{-- TABEL PEMAKAIAN BAHAN --}}
            <table class="w-full text-sm">
                <thead class="bg-zinc-50 dark:bg-zinc-900/50">
                    <tr class="border-b border-zinc-200 dark:border-zinc-700">
                        <th class="px-4 py-3 text-left font-medium text-zinc-600 dark:text-zinc-400"
                            style="width: 4%;">No</th>
                        <th class="px-4 py-3 text-left font-medium text-zinc-600 dark:text-zinc-400"
                            style="width: 11%;">Invoice</th>
                        <th class="px-4 py-3 text-left font-medium text-zinc-600 dark:text-zinc-400"
                            style="width: 15%;">Peminjam</th>
                        <th class="px-4 py-3 text-left font-medium text-zinc-600 dark:text-zinc-400"
                            style="width: 11%;">Praktikum</th>
                        <th class="px-4 py-3 text-left font-medium text-zinc-600 dark:text-zinc-400"
                            style="width: 20%;">Bahan & Sisa Gudang</th>
                        <th class="px-4 py-3 text-center font-medium text-zinc-600 dark:text-zinc-400"
                            style="width: 13%;">Jumlah Pemakaian</th>
                        <th class="px-4 py-3 text-left font-medium text-zinc-600 dark:text-zinc-400"
                            style="width: 10%;">Status</th>
                        <th class="px-4 py-3 text-center font-medium text-zinc-600 dark:text-zinc-400"
                            style="width: 12%;">Aksi</th>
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
                                        {{-- ⬅️ Menggunakan floatval() --}}
                                        <div class="font-semibold text-zinc-700 dark:text-zinc-300">Total:
                                            {{ floatval($p->bahan->total_stok) }} {{ $p->bahan->satuan }}</div>
                                        @if ($p->bahan->stok_botol > 0)
                                            <div>{{ floatval($p->bahan->stok_botol) }} botol tertutup</div>
                                        @endif
                                        @if ($p->bahan->stok > 0)
                                            <div
                                                class="{{ $p->bahan->stok <= 5 ? 'text-red-600 font-semibold' : '' }}">
                                                Sisa botol: {{ floatval($p->bahan->stok) }} {{ $p->bahan->satuan }}</div>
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
                            <td class="px-4 py-3">
                                @php $bahanSelesai = $p->status === 'diserahkan' && $p->invoice?->status === 'selesai'; @endphp
                                <flux:badge :color="$bahanSelesai ? 'zinc' : $p->status_color" size="sm">
                                    {{ $bahanSelesai ? 'Selesai' : $p->status_label }}
                                </flux:badge>
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex justify-center">
                                    @if ($p->isMenunggu() || $p->status_perubahan === 'menunggu')
                                        <button
                                            @click="openRow = (openRow === {{ $p->id }} ? null : {{ $p->id }})"
                                            class="px-3 py-1 bg-blue-600 text-white text-xs font-semibold rounded hover:bg-blue-700">
                                            Proses / Detail
                                        </button>
                                    @elseif($p->isDitolak())
                                        <span class="text-xs font-semibold text-red-500 bg-red-50 dark:bg-red-900/20 px-2 py-1 rounded">Ditolak</span>
                                    @else
                                        <span class="text-xs text-zinc-400">—</span>
                                    @endif
                                </div>
                            </td>
                        </tr>

                        {{-- ROW EXPANDED (FORM PROSES BAHAN) --}}
                        @if ($p->isMenunggu() || $p->status_perubahan === 'menunggu')
                            <tr x-show="openRow === {{ $p->id }}" x-collapse
                                class="bg-zinc-50 dark:bg-zinc-800/30">
                                <td colspan="8" class="p-4 border-b border-zinc-200 dark:border-zinc-700">
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                                        {{-- FORM EDIT JUMLAH --}}
                                        <div
                                            class="rounded-lg border border-zinc-200 dark:border-zinc-700 p-4 bg-white dark:bg-zinc-900">
                                            <h4 class="font-bold mb-3 text-sm">Koreksi Jumlah (Admin)</h4>
                                            <form method="POST"
                                                action="{{ route('admin.pengajuan.update-jumlah', $p->invoice_id) }}">
                                                @csrf
                                                <div class="flex items-center gap-2">
                                                    <input type="hidden" name="bahan[0][id]"
                                                        value="{{ $p->id }}">
                                                    {{-- ⬅️ Tambah step="any" dan floatval --}}
                                                    <input type="number" step="any" name="bahan[0][jumlah]"
                                                        value="{{ floatval($p->jumlah_usulan ?? $p->jumlah) }}" min="0"
                                                        required
                                                        class="w-24 border rounded px-2 py-1 text-sm dark:bg-zinc-800 dark:text-zinc-100">
                                                    <span class="text-xs text-zinc-500">{{ $p->bahan->satuan }}</span>
                                                    <flux:button type="submit" size="sm" variant="primary">
                                                        Simpan Jumlah</flux:button>
                                                </div>
                                            </form>
                                        </div>

                                        {{-- TOMBOL SETUJUI / TOLAK PER-ITEM --}}
                                        @if ($p->isMenunggu())
                                            <div
                                                class="rounded-lg border border-zinc-200 dark:border-zinc-700 p-4 bg-white dark:bg-zinc-900">
                                                <h4 class="font-bold mb-3 text-sm">Aksi Pengajuan (Bahan)</h4>
                                                <div class="flex gap-2">
                                                    <form method="POST"
                                                        action="{{ route('admin.pengajuan.bahan.setujui', $p->id) }}"
                                                        class="flex-1">
                                                        @csrf
                                                        <flux:button type="submit" variant="primary" icon="check"
                                                            class="w-full bg-green-600 hover:bg-green-700"
                                                            onclick="return confirm('Setujui pemakaian bahan ini?')">
                                                            Setujui</flux:button>
                                                    </form>
                                                    <form method="POST"
                                                        action="{{ route('admin.pengajuan.bahan.tolak', $p->id) }}"
                                                        class="flex-1">
                                                        @csrf
                                                        <flux:button type="submit" variant="danger" icon="x-mark"
                                                            class="w-full"
                                                            onclick="return confirm('Tolak pemakaian bahan ini?')">Tolak
                                                        </flux:button>
                                                    </form>
                                                </div>
                                            </div>
                                        @endif

                                        {{-- PANEL USULAN MAHASISWA (TETAP ADA UNTUK BAHAN) --}}
                                        @if ($p->status_perubahan === 'menunggu')
                                            <div
                                                class="md:col-span-2 rounded-lg border border-yellow-300 bg-yellow-50 p-4">
                                                <h4 class="font-bold text-yellow-800 mb-2">Mahasiswa Mengusulkan
                                                    Perubahan: <b>{{ floatval($p->jumlah_usulan) }}</b></h4>
                                                <div class="flex gap-2">
                                                    <form method="POST"
                                                        action="{{ route('admin.pengajuan.proses-usulan') }}"
                                                        class="flex-1">
                                                        @csrf
                                                        <input type="hidden" name="invoice_id"
                                                            value="{{ $p->invoice_id }}">
                                                        <input type="hidden" name="action" value="setujui">
                                                        <input type="hidden" name="approve_bahan_id"
                                                            value="{{ $p->id }}">
                                                        <flux:button type="submit" size="sm" variant="primary"
                                                            icon="check" class="w-full">Setujui Usulan</flux:button>
                                                    </form>
                                                    <form method="POST"
                                                        action="{{ route('admin.pengajuan.proses-usulan') }}"
                                                        class="flex-1">
                                                        @csrf
                                                        <input type="hidden" name="invoice_id"
                                                            value="{{ $p->invoice_id }}">
                                                        <input type="hidden" name="action" value="tolak">
                                                        <input type="hidden" name="reject_bahan_id"
                                                            value="{{ $p->id }}">
                                                        <flux:button type="submit" size="sm" variant="danger"
                                                            icon="x-mark" class="w-full">Tolak Usulan</flux:button>
                                                    </form>
                                                </div>
                                            </div>
                                        @endif

                                    </div>
                                </td>
                            </tr>
                        @endif
                    @empty
                        <tr>
                            <td colspan="8" class="px-4 py-12 text-center text-zinc-400">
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
    </div>

</x-layouts::app.sidebar>