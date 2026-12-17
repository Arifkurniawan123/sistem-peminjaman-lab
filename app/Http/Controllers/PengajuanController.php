<?php

namespace App\Http\Controllers;

use App\Models\Alat;
use App\Models\Invoice;
use App\Models\Pemakaian;
use App\Models\Peminjaman;
use App\Validations\PengajuanValidation;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PengajuanController extends Controller
{
    /** Filter tab Alat -> status peminjaman yang ditampilkan. */
    private const FILTER_ALAT = [
        'menunggu' => ['menunggu'],
        'dipinjam' => ['dipinjam', 'sebagian'],
        'selesai'  => ['dikembalikan', 'ditolak'],
    ];

    // ==========================================================
    // 1. HALAMAN UTAMA (LIST PENGAJUAN)
    // ==========================================================
    public function index(Request $request)
    {
        $title  = 'Pengajuan Masuk';
        $tab    = $request->get('tab', 'alat');
        $filter = $request->get('filter', 'semua');
        $search = $request->get('search');

        $query = $tab === 'bahan'
            ? $this->queryBahan($filter)
            : $this->queryAlat($filter);

        if ($search) {
            $this->terapkanPencarian($query, (string) $search);
        }

        $data = $query->paginate(10)->withQueryString();

        return view('components.admin.pengajuan.index', compact('title', 'tab', 'filter', 'data', 'search'));
    }

    private function queryAlat(string $filter): Builder
    {
        $query = Peminjaman::with(['peminjam', 'praktikum', 'alat', 'invoice'])->latest();

        if (isset(self::FILTER_ALAT[$filter])) {
            $query->whereIn('status', self::FILTER_ALAT[$filter]);
        }

        return $query;
    }

    private function queryBahan(string $filter): Builder
    {
        $query = Pemakaian::with(['peminjam', 'praktikum', 'bahan', 'invoice'])->latest();

        match ($filter) {
            'menunggu'   => $query->where('status', 'menunggu'),
            'diserahkan' => $query->where('status', 'diserahkan')
                ->whereDoesntHave('invoice', fn($qi) => $qi->where('status', 'selesai')),
            'selesai'    => $query->where(function ($q) {
                $q->where('status', 'ditolak')
                    ->orWhere(fn($q2) => $q2->where('status', 'diserahkan')
                        ->whereHas('invoice', fn($qi) => $qi->where('status', 'selesai')));
            }),
            default      => null,
        };

        return $query;
    }

    private function terapkanPencarian(Builder $query, string $search): void
    {
        $like = '%' . $search . '%';

        $query->where(function ($q) use ($like) {
            $q->whereHas('peminjam', fn($qp) => $qp->where('nama', 'like', $like))
                ->orWhereHas('praktikum', fn($qr) => $qr->where('nama', 'like', $like))
                ->orWhereHas('invoice', fn($qi) => $qi->where('kode_invoice', 'like', $like));
        });
    }

    // ==========================================================
    // 2. NOTIFIKASI (PENGAJUAN & USULAN BARU)
    // ==========================================================
    public function checkNotifications(Request $request)
    {
        $latestId = (int) Invoice::max('id');

        // Hitung pengajuan baru (invoice menunggu)
        $pendingInvoices = Invoice::where('status', 'menunggu')->count();

        // Hitung usulan baru (bahan yang status_perubahan = 'menunggu')
        $pendingUsulan = Pemakaian::where('status_perubahan', 'menunggu')->count();

        $items  = [];
        $lastId = $latestId;

        // 1. Ambil data pengajuan baru (jika ada parameter after_id)
        if ($request->filled('after_id')) {
            $invoices = Invoice::with('peminjam:id,nama')
                ->withCount(['peminjamanAlat', 'pemakaianBahan'])
                ->where('status', 'menunggu')
                ->where('id', '>', (int) $request->query('after_id'))
                ->orderBy('id')
                ->limit(10)
                ->get();

            $items = $invoices->map(fn($inv) => [
                'id'   => $inv->id,
                'nama' => $inv->peminjam->nama ?? '-',
                'tipe' => $this->labelTipe($inv),
            ])->all();

            if ($invoices->isNotEmpty()) {
                $lastId = (int) $invoices->max('id');
            }
        }

        // 2. Ambil data usulan bahan yang baru masuk (1 jam terakhir biar ga spam)
        $usulanBaru = Pemakaian::with(['peminjam:id,nama', 'bahan:id,nama_bahan'])
            ->where('status_perubahan', 'menunggu')
            ->where('updated_at', '>=', now()->subHour())
            ->orderBy('updated_at', 'desc')
            ->limit(5)
            ->get()
            ->map(fn($p) => [
                'id'     => $p->id,
                'nama'   => $p->peminjam->nama ?? '-',
                'bahan'  => $p->bahan->nama_bahan ?? '-',
                'jumlah' => floatval($p->jumlah_usulan)
            ])->all();

        return response()->json([
            'latest_id'      => $lastId,
            'pending'        => $pendingInvoices,
            'pending_usulan' => $pendingUsulan,
            'items'          => $items,
            'usulan_baru'    => $usulanBaru,
        ]);
    }

    /** Helper untuk notifikasi: Menentukan tipe pengajuan (Alat / Bahan / Keduanya). */
    private function labelTipe(Invoice $invoice): string
    {
        return match (true) {
            $invoice->peminjaman_alat_count > 0 && $invoice->pemakaian_bahan_count > 0 => 'Alat + Bahan',
            $invoice->peminjaman_alat_count > 0 => 'Alat',
            default => 'Bahan',
        };
    }

    // ==========================================================
    // 3. AKSI EDIT JUMLAH (ADMIN)
    // ==========================================================
    public function updateJumlah(Request $request, $id)
    {
        $request->validate(
            PengajuanValidation::updateJumlah(),
            PengajuanValidation::messages()
        );

        DB::beginTransaction();
        try {
            $diperbarui = 0;

            // ================= UPDATE ALAT =================
            foreach ($request->input('alat') ?? [] as $item) {
                $peminjaman = Peminjaman::with('alat')->findOrFail($item['id']);

                if ($peminjaman->isMenunggu()) {
                    $jumlahBaru   = (int) $item['jumlah'];
                    $stokTersedia = $peminjaman->alat->stok;

                    if ($jumlahBaru > $stokTersedia) {
                        throw new \DomainException(
                            "Gagal! Jumlah alat \"{$peminjaman->alat->nama_alat}\" ({$jumlahBaru}) "
                                . "melebihi stok tersedia ({$stokTersedia})."
                        );
                    }

                    $peminjaman->update(['jumlah' => $jumlahBaru]);
                    $diperbarui++;
                }
            }

            // ================= UPDATE BAHAN =================
            foreach ($request->input('bahan') ?? [] as $item) {
                $pemakaian = Pemakaian::with(['bahan', 'invoice'])->findOrFail($item['id']);
                $baru      = round((float) $item['jumlah'], 4);

                if ($pemakaian->isMenunggu()) {
                    $pemakaian->update(['jumlah' => $baru]);
                    $diperbarui++;
                    continue;
                }

                if ($pemakaian->isDitolak()) {
                    throw new \DomainException("Bahan {$pemakaian->bahan->nama_bahan} sudah ditolak, jumlahnya tidak bisa diubah.");
                }

                if (in_array($pemakaian->invoice?->status, ['selesai', 'ditolak'], true)) {
                    throw new \DomainException("Transaksi {$pemakaian->invoice->kode_invoice} sudah {$pemakaian->invoice->status}, jumlah bahan tidak bisa diubah lagi.");
                }

                $lama    = round((float) $pemakaian->jumlah, 4);
                $selisih = round($baru - $lama, 4);

                if ($selisih > 0) {
                    $stokTersedia = round((float) $pemakaian->bahan->total_stok, 4);

                    if ($selisih > $stokTersedia) {
                        throw new \DomainException(
                            "Gagal! Jumlah bahan \"{$pemakaian->bahan->nama_bahan}\" ({$baru}) "
                                . "melebihi stok tersedia ({$stokTersedia} {$pemakaian->bahan->satuan})."
                        );
                    }

                    $pemakaian->bahan->ambilStok($selisih);
                } elseif ($selisih < 0) {
                    $pemakaian->bahan->kembalikanStok(abs($selisih));
                }

                $data = ['jumlah' => $baru];

                if ($pemakaian->status_perubahan === 'menunggu') {
                    $data['jumlah_usulan']    = null;
                    $data['status_perubahan'] = 'disetujui';
                }

                $pemakaian->update($data);
                $diperbarui++;
            }

            DB::commit();

            if ($diperbarui === 0) {
                return back()->with('error', 'Tidak ada jumlah yang diperbarui.');
            }

            return back()->with('success', 'Jumlah berhasil diperbarui.');
        } catch (\DomainException $e) {
            DB::rollBack();
            return back()->with('error', $e->getMessage());
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal memperbarui: ' . $e->getMessage());
        }
    }

    // ==========================================================
    // 4. AKSI SETUJUI / TOLAK PER-ITEM (ALAT)
    // ==========================================================
    public function setujuiItemAlat($id)
    {
        $peminjaman = Peminjaman::findOrFail($id);

        if (!$peminjaman->isMenunggu()) {
            return back()->with('error', 'Peminjaman alat ini sudah diproses.');
        }

        DB::beginTransaction();
        try {
            $alat = $peminjaman->alat;

            if ($alat->stok < $peminjaman->jumlah) {
                throw new \Exception("Stok alat {$alat->nama_alat} tidak cukup. Tersedia: {$alat->stok}");
            }

            $alat->decrement('stok', $peminjaman->jumlah);
            $peminjaman->update(['status' => 'dipinjam']);

            $peminjaman->invoice?->sinkronStatus();

            DB::commit();
            return back()->with('success', "Alat \"{$alat->nama_alat}\" disetujui.");
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal menyetujui: ' . $e->getMessage());
        }
    }

    public function tolakItemAlat($id)
    {
        $peminjaman = Peminjaman::findOrFail($id);

        if (!$peminjaman->isMenunggu()) {
            return back()->with('error', 'Peminjaman alat ini sudah diproses.');
        }

        DB::beginTransaction();
        try {
            $peminjaman->update(['status' => 'ditolak']);
            $peminjaman->invoice?->sinkronStatus();

            DB::commit();
            return back()->with('success', 'Peminjaman alat ditolak.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal menolak: ' . $e->getMessage());
        }
    }

    // ==========================================================
    // 5. AKSI SETUJUI / TOLAK PER-ITEM (BAHAN)
    // ==========================================================
    public function setujuiItemBahan($id)
    {
        $pemakaian = Pemakaian::findOrFail($id);

        if (!$pemakaian->isMenunggu()) {
            return back()->with('error', 'Pemakaian bahan ini sudah diproses.');
        }

        DB::beginTransaction();
        try {
            $bahan = $pemakaian->bahan;

            if ($bahan->stok < $pemakaian->jumlah_loose) {
                throw new \Exception("Stok sisa botol {$bahan->nama_bahan} tidak cukup. Tersedia: {$bahan->stok} {$bahan->satuan}");
            }

            if ($bahan->stok_botol < $pemakaian->jumlah_botol) {
                throw new \Exception("Stok botol {$bahan->nama_bahan} tidak cukup. Tersedia: {$bahan->stok_botol} botol");
            }

            if ($pemakaian->jumlah > 0) {
                $bahan->ambilStok($pemakaian->jumlah);
            }

            $pemakaian->update(['status' => 'diserahkan']);
            $pemakaian->invoice?->sinkronStatus();

            DB::commit();
            return back()->with('success', "Bahan \"{$bahan->nama_bahan}\" disetujui.");
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal menyetujui: ' . $e->getMessage());
        }
    }

    public function tolakItemBahan($id)
    {
        $pemakaian = Pemakaian::findOrFail($id);

        if (!$pemakaian->isMenunggu()) {
            return back()->with('error', 'Pemakaian bahan ini sudah diproses.');
        }

        DB::beginTransaction();
        try {
            $pemakaian->update(['status' => 'ditolak']);
            $pemakaian->invoice?->sinkronStatus();

            DB::commit();
            return back()->with('success', 'Pemakaian bahan ditolak.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal menolak: ' . $e->getMessage());
        }
    }

    // ==========================================================
    // 6. AKSI SETUJUI / TOLAK USULAN PERUBAHAN
    // ==========================================================
    public function prosesUsulan(Request $request)
    {
        $request->validate(
            PengajuanValidation::prosesUsulan(),
            PengajuanValidation::messages()
        );

        $invoice = Invoice::findOrFail($request->invoice_id);

        DB::beginTransaction();
        try {
            if ($request->action === 'setujui') {
                if ($request->filled('approve_alat_id')) {
                    $this->setujuiUsulanAlat($request->approve_alat_id);
                }
                if ($request->filled('approve_bahan_id')) {
                    $this->setujuiUsulanBahan($request->approve_bahan_id);
                }
                $pesan = 'Usulan disetujui.';
            } else {
                if ($request->filled('reject_alat_id')) {
                    Peminjaman::findOrFail($request->reject_alat_id)
                        ->update(['jumlah_usulan' => null, 'status_perubahan' => 'ditolak']);
                }
                if ($request->filled('reject_bahan_id')) {
                    Pemakaian::findOrFail($request->reject_bahan_id)
                        ->update(['jumlah_usulan' => null, 'status_perubahan' => 'ditolak']);
                }
                $pesan = 'Usulan ditolak.';
            }

            $invoice->sinkronStatus();

            DB::commit();
            return back()->with('success', $pesan);
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal: ' . $e->getMessage());
        }
    }

    private function setujuiUsulanAlat($id): void
    {
        $peminjaman = Peminjaman::findOrFail($id);

        if (is_null($peminjaman->jumlah_usulan)) {
            return;
        }

        $selisih = $peminjaman->jumlah_usulan - $peminjaman->jumlah;

        if (in_array($peminjaman->status, ['menunggu', 'dipinjam'])) {
            $alat = $peminjaman->alat;
            $selisih > 0
                ? $alat->decrement('stok', $selisih)
                : $alat->increment('stok', abs($selisih));
        }

        $dataUpdate = [
            'jumlah'           => $peminjaman->jumlah_usulan,
            'jumlah_usulan'    => null,
            'status_perubahan' => 'disetujui',
        ];

        if ($peminjaman->status === 'dikembalikan') {
            $dataUpdate['jumlah_kembali'] = $peminjaman->jumlah_usulan;
        }

        $peminjaman->update($dataUpdate);
    }

    private function setujuiUsulanBahan($id): void
    {
        $pemakaian = Pemakaian::findOrFail($id);

        if (is_null($pemakaian->jumlah_usulan)) {
            return;
        }

        $selisih = round((float) $pemakaian->jumlah_usulan - (float) $pemakaian->jumlah, 4);

        if ($pemakaian->status !== 'ditolak') {
            $bahan = $pemakaian->bahan;

            if ($selisih > 0) {
                $bahan->ambilStok($selisih);
            } elseif ($selisih < 0) {
                $bahan->kembalikanStok(abs($selisih));
            }
        }

        $pemakaian->update([
            'jumlah'           => $pemakaian->jumlah_usulan,
            'jumlah_usulan'    => null,
            'status_perubahan' => 'disetujui',
        ]);
    }

    // ==========================================================
    // 7. AKSI PENGEMBALIAN ALAT
    // ==========================================================
    public function terimaKembali(Request $request, $id)
    {
        $request->validate(
            PengajuanValidation::terimaKembali(),
            PengajuanValidation::messages()
        );

        $peminjaman = Peminjaman::findOrFail($id);

        if ($peminjaman->isSelesai()) {
            return back()->with('error', 'Sudah selesai.');
        }

        $sisa          = $peminjaman->sisaBelumKembali();
        $jumlahKembali = (int) $request->input('jumlah_kembali', $sisa);

        if ($jumlahKembali < 1 || $jumlahKembali > $sisa) {
            return back()->with('error', 'Jumlah tidak valid.');
        }

        DB::transaction(function () use ($request, $peminjaman, $jumlahKembali) {
            if ($request->kondisi_kembali === 'baik') {
                Alat::where('id', $peminjaman->alat_id)->increment('stok', $jumlahKembali);
            } else {
                $peminjaman->jumlah_rusak += $jumlahKembali;
            }

            $peminjaman->jumlah_kembali += $jumlahKembali;

            $semuaKembali       = $peminjaman->sudahKembaliSemua();
            $peminjaman->status = $semuaKembali ? 'dikembalikan' : 'sebagian';
            if ($semuaKembali) {
                $peminjaman->tanggal_kembali = now();
            }

            $peminjaman->kondisi_kembali = $peminjaman->adaRusakBelumDiganti() ? 'rusak' : 'baik';
            if ($request->keterangan) {
                $peminjaman->keterangan = $request->keterangan;
            }

            $peminjaman->save();
            $peminjaman->invoice?->sinkronStatus();
        });

        return back()->with('success', 'Alat berhasil dikembalikan.');
    }

    // ==========================================================
    // 8. SOFT DELETE ITEM FINAL (hanya di Pengajuan)
    // ==========================================================
    public function hapusItemAlat($id)
    {
        $peminjaman = Peminjaman::with('alat')->findOrFail($id);

        if (!$peminjaman->isSelesai()) {
            return back()->with('error', 'Hanya alat dengan status selesai (dikembalikan/ditolak) yang bisa dihapus.');
        }

        $nama = $peminjaman->alat->nama_alat ?? 'Alat';
        $peminjaman->delete();

        return back()->with('success', "Data peminjaman \"{$nama}\" berhasil dihapus.");
    }

    public function hapusItemBahan($id)
    {
        $pemakaian = Pemakaian::with('bahan')->findOrFail($id);

        $final = $pemakaian->isDitolak()
            || ($pemakaian->isDiserahkan() && $pemakaian->invoice?->status === 'selesai');

        if (!$final) {
            return back()->with('error', 'Hanya bahan dengan status final yang bisa dihapus.');
        }

        $nama = $pemakaian->bahan->nama_bahan ?? 'Bahan';
        $pemakaian->delete();

        return back()->with('success', "Data pemakaian \"{$nama}\" berhasil dihapus.");
    }
}
