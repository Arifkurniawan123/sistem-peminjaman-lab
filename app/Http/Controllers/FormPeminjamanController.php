<?php

namespace App\Http\Controllers;

use App\Models\Alat;
use App\Models\Bahan;
use App\Models\Invoice;
use App\Models\Pemakaian;
use App\Models\Peminjam;
use App\Models\Peminjaman;
use App\Models\Praktikum;
use App\Validations\FormPeminjamanValidation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class FormPeminjamanController extends Controller
{
    public function formPeminjam()
    {
        $title      = 'Form Peminjam';
        $praktikums = Praktikum::orderBy('nama')->get();
        $alats      = Alat::with('ukuran')                    // ⬅️ TAMBAH with('ukuran')
            ->where('stok', '>', 0)
            ->orderBy('nama_alat')
            ->get();
        $bahans     = Bahan::where(function ($q) {
            $q->where('stok', '>', 0)
                ->orWhere('stok_botol', '>', 0);
        })
            ->orderBy('nama_bahan')
            ->get();

        return view('components.public.form-peminjam', compact('title', 'praktikums', 'alats', 'bahans'));
    }

    public function storeFormPeminjam(Request $request)
    {
        // ==========================================================
        // 1. VALIDASI FORM
        // (Sekarang mencakup validasi stok alat secara real-time)
        // ==========================================================
        $validated = $request->validate(
            FormPeminjamanValidation::store(),
            FormPeminjamanValidation::messages()
        );

        // ==========================================================
        // 2. VALIDASI SILANG: NIM sudah terdaftar? Nama harus sama
        // ==========================================================
        $peminjamLama = Peminjam::where('identitas', $request->identitas)->first();

        if ($peminjamLama && strcasecmp(trim($peminjamLama->nama), trim($request->nama)) !== 0) {
            return back()
                ->withErrors([
                    'identitas' => "NIM/NIP {$request->identitas} sudah terdaftar atas nama \"{$peminjamLama->nama}\". "
                        . "Periksa kembali NIM atau nama Anda.",
                ])
                ->withInput();
        }

        // ==========================================================
        // 3. VALIDASI: Minimal 1 alat atau 1 bahan
        // ==========================================================
        $hasAlat  = !empty(array_filter($request->items_alat ?? [], fn($i) => !empty($i['alat_id'])));
        $hasBahan = !empty(array_filter($request->items_bahan ?? [], fn($i) => !empty($i['bahan_id'])));

        if (!$hasAlat && !$hasBahan) {
            return back()
                ->withErrors(['items' => 'Pilih minimal 1 alat atau 1 bahan.'])
                ->withInput();
        }

        // ==========================================================
        // 4. SIMPAN TRANSAKSI (atomic)
        // ==========================================================
        DB::beginTransaction();
        try {
            // 4a. Peminjam — update kontak kalau sudah ada, buat baru kalau belum
            $peminjam = $peminjamLama;

            if ($peminjam) {
                $peminjam->update([
                    'tipe'           => $request->tipe,
                    'prodi_instansi' => $request->prodi_instansi,
                    'no_hp'          => $request->no_hp,
                    'praktikum_id'   => $request->praktikum_id,
                ]);
            } else {
                $peminjam = Peminjam::create([
                    'nama'           => $request->nama,
                    'identitas'      => $request->identitas,
                    'tipe'           => $request->tipe,
                    'prodi_instansi' => $request->prodi_instansi,
                    'no_hp'          => $request->no_hp,
                    'praktikum_id'   => $request->praktikum_id,
                ]);
            }

            // 4b. Invoice
            $invoice = Invoice::create([
                'kode_invoice' => $this->generateKodeInvoice(),
                'peminjam_id'  => $peminjam->id,
                'praktikum_id' => $request->praktikum_id,
                'status'       => 'menunggu',
                'keterangan'   => $request->keterangan,
            ]);

            // 4c. Alat (TANPA potong stok — potong saat admin approve)
            if ($hasAlat) {
                foreach ($request->items_alat as $item) {
                    if (empty($item['alat_id'])) {
                        continue;
                    }

                    $alat   = Alat::findOrFail($item['alat_id']);
                    $jumlah = (int) $item['jumlah'];

                    // Lapis pertahanan kedua (jika validasi form di-bypass)
                    if ($alat->stok < $jumlah) {
                        throw new \Exception("Stok alat \"{$alat->nama_alat}\" tidak cukup. Tersedia: {$alat->stok}, diminta: {$jumlah}.");
                    }

                    Peminjaman::create([
                        'invoice_id'     => $invoice->id,
                        'peminjam_id'    => $peminjam->id,
                        'praktikum_id'   => $request->praktikum_id,
                        'alat_id'        => $item['alat_id'],
                        'tanggal_pinjam' => now(),
                        'jumlah'         => $jumlah,
                        'jumlah_kembali' => 0,
                        'status'         => 'menunggu',
                        'keterangan'     => $request->keterangan,
                    ]);
                }
            }

            // 4d. Bahan (jumlah diisi nanti saat admin approve)
            if ($hasBahan) {
                foreach ($request->items_bahan as $item) {
                    if (empty($item['bahan_id'])) {
                        continue;
                    }

                    Pemakaian::create([
                        'invoice_id'    => $invoice->id,
                        'peminjam_id'   => $peminjam->id,
                        'praktikum_id'  => $request->praktikum_id,
                        'bahan_id'      => $item['bahan_id'],
                        'tanggal_pakai' => now(),
                        'jumlah'        => 0,
                        'jumlah_botol'  => 0,
                        'jumlah_loose'  => 0,
                        'status'        => 'menunggu',
                        'keterangan'    => $request->keterangan,
                    ]);
                }
            }

            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            return back()
                ->with('error', 'Gagal menyimpan pengajuan: ' . $e->getMessage())
                ->withInput();
        }

        return redirect()
            ->route('peminjam.invoice.show', $invoice->kode_invoice)
            ->with('success', 'Pengajuan berhasil! Simpan kode invoice ini untuk mengecek status.');
    }


    private function generateKodeInvoice(): string
    {
        do {
            $kode = 'INV-' . date('Ymd') . '-' . strtoupper(Str::random(4));
        } while (Invoice::where('kode_invoice', $kode)->exists());

        return $kode;
    }
}
