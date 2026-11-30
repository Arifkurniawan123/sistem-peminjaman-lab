<?php

namespace App\Http\Controllers;

use App\Exports\ErrorReportExport;
use App\Exports\TemplateAlatExport;
use App\Exports\TemplateBahanExport;
use App\Imports\AlatImport;
use App\Imports\BahanImport;
use App\Models\Alat;
use App\Models\Bahan;
use App\Models\Kategori;
use App\Models\Satuan;
use App\Models\Ukuran;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;

class ImportController extends Controller
{
    private const TIPE_VALID  = ['alat', 'bahan'];
    private const MAX_BARIS   = 1000;
    private const KOLOM_WAJIB = [
        'alat'  => ['nama_alat', 'satuan', 'stok'],
        'bahan' => ['nama_bahan', 'satuan', 'sisa_loose'],
    ];

    public function index(Request $request, ?string $tipe = null)
    {
        $tipe = $this->tentukanTipe($request, $tipe);

        return view('components.admin.import.index', [
            'title'   => 'Import Data ' . ucfirst($tipe),
            'tipe'    => $tipe,
            'preview' => session($this->kunciSession($tipe)),
        ]);
    }

    public function template(Request $request, ?string $tipe = null)
    {
        $tipe = $this->tentukanTipe($request, $tipe);

        return $tipe === 'alat'
            ? Excel::download(new TemplateAlatExport, 'template-alat.xlsx')
            : Excel::download(new TemplateBahanExport, 'template-bahan.xlsx');
    }

    public function preview(Request $request, ?string $tipe = null)
    {
        $tipe = $this->tentukanTipe($request, $tipe);

        $request->validate([
            'file' => 'required|file|mimes:xlsx,xls,csv,txt|max:5120',
            'mode' => 'required|in:insert,upsert',
        ]);

        try {
            $import = $tipe === 'alat' ? new AlatImport : new BahanImport;
            Excel::import($import, $request->file('file'));
        } catch (\Throwable $e) {
            report($e);
            return back()->with('error', 'File tidak bisa dibaca. Pastikan formatnya benar dan tidak rusak.');
        }

        $baris = array_values($import->rows);

        if (empty($baris)) {
            return back()->with('error', 'File kosong atau tidak ada baris data yang terbaca.');
        }

        if (count($baris) > self::MAX_BARIS) {
            return back()->with('error', 'Maksimal ' . self::MAX_BARIS . ' baris per import. Pecah file Excel kamu.');
        }

        $hilang = array_diff(self::KOLOM_WAJIB[$tipe], array_keys($baris[0]));
        if ($hilang) {
            return back()->with(
                'error',
                'Kolom wajib tidak ditemukan: ' . implode(', ', $hilang) . '. Gunakan template yang disediakan.'
            );
        }

        $mode = $request->input('mode');

        [$valid, $errors] = $tipe === 'alat'
            ? $this->validasiAlat($baris, $mode)
            : $this->validasiBahan($baris, $mode);

        session([$this->kunciSession($tipe) => [
            'rows'   => $valid,
            'errors' => $errors,
            'mode'   => $mode,
        ]]);

        return back();
    }

    public function store(Request $request, ?string $tipe = null)
    {
        $tipe = $this->tentukanTipe($request, $tipe);

        $preview = session($this->kunciSession($tipe));

        if (!$preview || empty($preview['rows'])) {
            return back()->with('error', 'Tidak ada data preview yang bisa diimport. Upload ulang file kamu.');
        }

        try {
            [$baru, $diperbarui, $dilewati] = DB::transaction(
                fn() => $tipe === 'alat'
                    ? $this->simpanAlat($preview['rows'], $preview['mode'])
                    : $this->simpanBahan($preview['rows'], $preview['mode'])
            );
        } catch (\Throwable $e) {
            report($e);
            return back()->with('error', 'Import gagal dan tidak ada data yang diubah. Detail ada di storage/logs/laravel.log.');
        }

        session()->forget($this->kunciSession($tipe));

        $pesan = "Import selesai: {$baru} data baru, {$diperbarui} diperbarui";
        if ($dilewati > 0) {
            $pesan .= ", {$dilewati} dilewati karena sudah ada";
        }

        return back()->with('success', $pesan . '.');
    }

    public function cancel(Request $request, ?string $tipe = null)
    {
        $tipe = $this->tentukanTipe($request, $tipe);
        session()->forget($this->kunciSession($tipe));

        return back();
    }

    public function errorReport(Request $request, ?string $tipe = null)
    {
        $tipe = $this->tentukanTipe($request, $tipe);

        $preview = session($this->kunciSession($tipe));

        if (!$preview || empty($preview['errors'])) {
            return back()->with('error', 'Tidak ada error untuk diunduh.');
        }

        return Excel::download(new ErrorReportExport($preview['errors']), "error-import-{$tipe}.xlsx");
    }

    // ==========================================================
    // VALIDASI & PENYIMPANAN (ALAT & BAHAN)
    // ==========================================================

    private function validasiAlat(array $baris, string $mode): array
    {
        $ada = Alat::with('ukuran')->get()->mapWithKeys(fn($a) => [
            $this->kunci($a->nama_alat, $a->ukuran?->nama) => true,
        ]);

        $valid = $errors = $dilihat = [];

        foreach ($baris as $i => $row) {
            $no       = $i + 2;
            $nama     = $this->bersih($row['nama_alat'] ?? null);
            $kategori = $this->bersih($row['kategori'] ?? null);
            $ukuran   = $this->bersih($row['ukuran'] ?? null);
            $satuan   = $this->bersih($row['satuan'] ?? null);
            $stok     = $this->angka($row['stok'] ?? null);
            $label    = trim(($nama ?? '') . ($ukuran ? " ({$ukuran})" : ''));

            $salah = [];
            if (!$nama)   $salah[] = 'nama alat kosong';
            if (!$satuan) $salah[] = 'satuan kosong';

            // Kolom alat.stok bertipe INTEGER (Postgres menolak desimal seperti 2.5)
            if ($stok === null || floor($stok) != $stok) {
                $salah[] = 'stok harus bilangan bulat 0 atau lebih';
            }

            if ($nama && mb_strlen($nama) > 255) $salah[] = 'nama alat terlalu panjang (maks. 255)';

            if ($salah) {
                $errors[] = "Baris {$no}: " . implode('; ', $salah) . '.';
                continue;
            }

            $kunci = $this->kunci($nama, $ukuran);

            if (isset($dilihat[$kunci])) {
                $errors[] = "Baris {$no}: '{$label}' sama dengan baris {$dilihat[$kunci]} di file.";
                continue;
            }
            $dilihat[$kunci] = $no;

            if ($mode === 'insert' && $ada->has($kunci)) {
                $errors[] = "Baris {$no}: '{$label}' sudah ada di database.";
                continue;
            }

            $valid[] = [
                'nama_alat' => $nama,
                'kategori'  => $kategori,
                'ukuran'    => $ukuran,
                'satuan'    => $satuan,
                'stok'      => (int) $stok,
            ];
        }

        return [$valid, $errors];
    }

    private function validasiBahan(array $baris, string $mode): array
    {
        $ada = Bahan::pluck('nama_bahan')->mapWithKeys(fn($n) => [$this->kunci($n) => true]);

        $valid = $errors = $dilihat = [];

        foreach ($baris as $i => $row) {
            $no     = $i + 2;
            $nama   = $this->bersih($row['nama_bahan'] ?? null);
            $merk   = $this->bersih($row['merk'] ?? null);
            $satuan = $this->bersih($row['satuan'] ?? null);

            $mentahLoose = $this->bersih($row['sisa_loose'] ?? null);
            $mentahBotol = $this->bersih($row['jumlah_botol'] ?? null);
            $mentahIsi   = $this->bersih($row['isi_per_botol'] ?? null);

            $stok        = $this->angka($mentahLoose);
            $stokBotol   = $this->angka($mentahBotol);
            $isiPerBotol = $this->angka($mentahIsi);

            $salah = [];
            if (!$nama)   $salah[] = 'nama bahan kosong';
            if (!$satuan) $salah[] = 'satuan kosong';
            if ($nama && mb_strlen($nama) > 255) $salah[] = 'nama bahan terlalu panjang (maks. 255)';

            // Sisa loose: WAJIB
            if ($stok === null) $salah[] = 'sisa loose wajib diisi (angka 0 atau lebih)';

            // Jumlah botol & isi per botol: BOLEH KOSONG, tapi kalau diisi harus valid
            // Jumlah botol itu hitungan botol utuh -> harus bilangan bulat (2.5 botol tidak boleh)
            if ($mentahBotol !== null && ($stokBotol === null || floor($stokBotol) != $stokBotol)) {
                $salah[] = 'jumlah botol harus bilangan bulat 0 atau lebih (atau kosongkan)';
            }
            if ($mentahIsi !== null && $isiPerBotol === null) {
                $salah[] = 'isi per botol harus angka 0 atau lebih (atau kosongkan)';
            }

            // Kalau ada botol, isi per botol harus ada (boleh desimal, mis. 0.5)
            if (($stokBotol ?? 0) > 0 && ($isiPerBotol ?? 0) <= 0) {
                $salah[] = 'isi per botol wajib diisi (lebih dari 0) karena jumlah botol lebih dari 0';
            }

            if ($salah) {
                $errors[] = "Baris {$no}: " . implode('; ', $salah) . '.';
                continue;
            }

            $kunci = $this->kunci($nama);

            if (isset($dilihat[$kunci])) {
                $errors[] = "Baris {$no}: '{$nama}' sama dengan baris {$dilihat[$kunci]} di file.";
                continue;
            }
            $dilihat[$kunci] = $no;

            if ($mode === 'insert' && $ada->has($kunci)) {
                $errors[] = "Baris {$no}: '{$nama}' sudah ada di database.";
                continue;
            }

            $valid[] = [
                'nama_bahan'    => $nama,
                'merk'          => $merk,
                'satuan'        => $satuan,
                'stok'          => $stok,
                'stok_botol'    => (int) ($stokBotol ?? 0),
                // Tanpa botol, isi per botol tidak bermakna -> kosongkan (konsisten dgn Bahan::ambilStok)
                'isi_per_botol' => (int) ($stokBotol ?? 0) > 0 ? ($isiPerBotol ?? 0) : 0,
            ];
        }

        return [$valid, $errors];
    }

    private function simpanAlat(array $rows, string $mode): array
    {
        $baru = $diperbarui = $dilewati = 0;
        $cacheUkuran = [];

        foreach ($rows as $r) {
            $this->ambilAtauBuat(Satuan::class, $r['satuan'], ['tipe' => 'alat']);

            // Tabel kategori tidak punya kolom "tipe"
            if (!empty($r['kategori'])) {
                $this->ambilAtauBuat(Kategori::class, $r['kategori']);
            }

            $ukuranId = null;
            if ($r['ukuran']) {
                $kunciUkuran = mb_strtolower($r['ukuran']);
                $cacheUkuran[$kunciUkuran] ??= $this->ambilAtauBuat(Ukuran::class, $r['ukuran'])->id;
                $ukuranId = $cacheUkuran[$kunciUkuran];
            }

            $isi = [
                'kategori' => $r['kategori'],
                'satuan'   => $r['satuan'],
                'stok'     => $r['stok'],
            ];

            // Cari tanpa peduli huruf besar/kecil (MySQL otomatis begitu, Postgres tidak)
            $alat = Alat::whereRaw('LOWER(nama_alat) = ?', [mb_strtolower($r['nama_alat'])])
                ->where('ukuran_id', $ukuranId) // null otomatis jadi "is null"
                ->first();

            if (!$alat) {
                Alat::create($isi + ['nama_alat' => $r['nama_alat'], 'ukuran_id' => $ukuranId]);
                $baru++;
            } elseif ($mode === 'upsert') {
                $alat->update($isi);
                $diperbarui++;
            } else {
                $dilewati++;
            }
        }

        return [$baru, $diperbarui, $dilewati];
    }

    private function simpanBahan(array $rows, string $mode): array
    {
        $baru = $diperbarui = $dilewati = 0;

        foreach ($rows as $r) {
            $this->ambilAtauBuat(Satuan::class, $r['satuan'], ['tipe' => 'bahan']);

            $isi = [
                'merk'          => $r['merk'],
                'satuan'        => $r['satuan'],
                'stok'          => $r['stok'],
                'stok_botol'    => $r['stok_botol'],
                'isi_per_botol' => $r['isi_per_botol'],
            ];

            $bahan = Bahan::whereRaw('LOWER(nama_bahan) = ?', [mb_strtolower($r['nama_bahan'])])->first();

            if (!$bahan) {
                Bahan::create($isi + ['nama_bahan' => $r['nama_bahan']]);
                $baru++;
            } elseif ($mode === 'upsert') {
                $bahan->update($isi);
                $diperbarui++;
            } else {
                $dilewati++;
            }
        }

        return [$baru, $diperbarui, $dilewati];
    }

    // ==========================================================
    // HELPER
    // ==========================================================

    private function tentukanTipe(Request $request, ?string $tipe): string
    {
        $tipe ??= $request->input('tipe', 'alat');

        abort_unless(in_array($tipe, self::TIPE_VALID, true), 404);

        return $tipe;
    }

    private function kunciSession(string $tipe): string
    {
        return "import_preview_{$tipe}";
    }

    private function kunci(?string ...$bagian): string
    {
        return implode('|', array_map(fn($b) => mb_strtolower(trim((string) $b)), $bagian));
    }

    private function bersih(mixed $nilai): ?string
    {
        if ($nilai === null) return null;
        $teks = trim(preg_replace('/\s+/u', ' ', (string) $nilai));
        return $teks === '' ? null : $teks;
    }

    private function angka(mixed $nilai): ?float
    {
        if (is_string($nilai)) {
            $nilai = trim($nilai);

            // Format Indonesia: "2,5" -> "2.5" (hanya kalau tidak ada titik, supaya "1.000,5" tidak salah baca)
            if (str_contains($nilai, ',') && !str_contains($nilai, '.')) {
                $nilai = str_replace(',', '.', $nilai);
            }
        }

        if ($nilai === null || $nilai === '' || !is_numeric($nilai)) return null;

        $angka = (float) $nilai;
        if ($angka < 0) return null;

        // Bulatkan 4 desimal: buang sisa floating point Excel (mis. 0.30000000000000004)
        return round($angka, 4);
    }

    /**
     * Cari data berdasarkan nama tanpa peduli huruf besar/kecil (meniru perilaku MySQL),
     * kalau belum ada baru dibuat. Dipakai untuk satuan, kategori, dan ukuran.
     */
    private function ambilAtauBuat(string $model, string $nama, array $tambahan = []): Model
    {
        $query = $model::query()->whereRaw('LOWER(nama) = ?', [mb_strtolower($nama)]);

        foreach ($tambahan as $kolom => $nilai) {
            $query->where($kolom, $nilai);
        }

        return $query->first() ?? $model::create(['nama' => $nama] + $tambahan);
    }
}