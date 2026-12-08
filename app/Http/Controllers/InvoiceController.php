<?php

namespace App\Http\Controllers;

use App\Models\Bahan;
use App\Models\Invoice;
use App\Models\Peminjaman;
use App\Models\Pemakaian;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class InvoiceController extends Controller
{
    // ==========================================================
    // AREA PUBLIK (MAHASISWA)
    // ==========================================================
    public function show($kode_invoice)
    {
        $title = 'Invoice Peminjaman';
        $invoice = Invoice::with(['peminjam', 'praktikum', 'peminjamanAlat.alat', 'pemakaianBahan.bahan'])
            ->where('kode_invoice', $kode_invoice)->firstOrFail();
        return view('components.public.invoice', compact('title', 'invoice'));
    }

    public function proses(Request $request)
    {
        $request->validate(['invoice_id' => 'required|exists:invoice,id']);
        $invoice = Invoice::findOrFail($request->invoice_id);

        // 1. Alat harus sudah dikembalikan semua
        $adaAlatAktif = $invoice->peminjamanAlat()
            ->whereIn('status', ['menunggu', 'dipinjam', 'sebagian'])
            ->exists();

        if ($adaAlatAktif) {
            return back()->with('error', 'Masih ada alat yang belum dikembalikan.');
        }

        // 2. Usulan perubahan harus sudah diproses admin (kalau tidak, usulan menggantung
        //    karena setelah invoice selesai admin tidak bisa memprosesnya lagi)
        $adaUsulanPending = $invoice->pemakaianBahan()
            ->where('status_perubahan', 'menunggu')
            ->exists();

        if ($adaUsulanPending) {
            return back()->with('error', 'Masih ada usulan yang menunggu persetujuan admin.');
        }

        // 3. Semua bahan yang menunggu / diserahkan harus sudah dilaporkan jumlahnya
        $adaBahanBelumDilaporkan = $invoice->pemakaianBahan()
            ->where(function ($q) {
                $q->where('status', 'menunggu')
                  ->orWhere(fn($q) => $q->where('status', 'diserahkan')->where('jumlah', 0));
            })->exists();

        if ($adaBahanBelumDilaporkan) {
            return redirect()
                ->route('peminjam.cek-order', ['kode_invoice' => $invoice->kode_invoice])
                ->with('error', 'Laporkan dulu jumlah pemakaian bahan.');
        }

        $invoice->update(['status' => 'selesai']);

        return redirect()
            ->route('peminjam.invoice.show', $invoice->kode_invoice)
            ->with('success', 'Peminjaman telah diselesaikan.');
    }

    public function cekOrder(Request $request)
    {
        $title = 'Cek Status Peminjaman';
        $invoice = null;
        if ($request->filled('kode_invoice')) {
            $invoice = Invoice::with(['peminjam', 'praktikum', 'peminjamanAlat.alat', 'pemakaianBahan.bahan'])
                ->where('kode_invoice', $request->kode_invoice)->first();
        }
        return view('components.public.cek-order', compact('title', 'invoice'));
    }

    public function prosesCekOrder(Request $request)
    {
        $data = $request->validate([
            'invoice_id'     => 'required|exists:invoice,id',
            'bahan'          => 'nullable|array',
            'bahan.*.id'     => 'required|integer',
            // numeric (bukan integer) supaya desimal seperti 0.5 / 2.75 diterima.
            // nullable karena input yang di-disable di form tidak ikut terkirim.
            'bahan.*.jumlah' => 'nullable|numeric|min:0',
            // 'alat' sudah tidak diperlukan karena alat tidak bisa diusulkan
        ]);

        $invoice = Invoice::findOrFail($data['invoice_id']);

        if (in_array($invoice->status, ['selesai', 'ditolak'])) {
            return back()->with('error', 'Transaksi sudah selesai, usulan perubahan tidak bisa dikirim lagi.');
        }

        DB::beginTransaction();
        try {
            // LOGIKA USULAN ALAT DIHAPUS. Fokus ke Bahan saja.

            // 1. Validasi & Simpan Usulan Bahan
            $terkirim = 0;

            if (!empty($data['bahan'])) {
                foreach ($data['bahan'] as $item) {
                    // Input yang di-disable (menunggu / ditolak / usulan pending) tidak mengirim jumlah
                    if (!isset($item['jumlah']) || $item['jumlah'] === '') {
                        continue;
                    }

                    $pemakaian = $invoice->pemakaianBahan()->findOrFail($item['id']);

                    // Usulan hanya berlaku untuk bahan yang SUDAH diserahkan
                    if ($pemakaian->status !== 'diserahkan') {
                        continue;
                    }

                    // Usulan sebelumnya masih menunggu admin -> jangan ditimpa
                    if ($pemakaian->status_perubahan === 'menunggu') {
                        continue;
                    }

                    $bahan         = $pemakaian->bahan;
                    $usulan        = round((float) $item['jumlah'], 4);
                    $jumlahSekarang = round((float) $pemakaian->jumlah, 4);

                    if ($usulan < $jumlahSekarang) {
                        throw new \Exception("Jumlah usulan bahan {$bahan->nama_bahan} tidak boleh kurang dari jumlah yang tercatat (" . floatval($jumlahSekarang) . ").");
                    }

                    // Tidak ada perubahan -> tidak perlu mengusulkan apa pun
                    if ($usulan === $jumlahSekarang) {
                        continue;
                    }

                    // Stok yang sudah dipakai sebelumnya sudah terpotong,
                    // jadi yang dibandingkan dengan stok tersisa hanya TAMBAHANNYA.
                    $tambahan     = round($usulan - $jumlahSekarang, 4);
                    $stokTersedia = round((float) $bahan->total_stok, 4);

                    if ($tambahan > $stokTersedia) {
                        throw new \Exception("Tambahan pemakaian bahan {$bahan->nama_bahan} (" . floatval($tambahan) . ") melebihi stok tersedia (" . floatval($stokTersedia) . " {$bahan->satuan}).");
                    }

                    $pemakaian->update(['jumlah_usulan' => $usulan, 'status_perubahan' => 'menunggu']);
                    $terkirim++;
                }
            }

            if ($terkirim === 0) {
                DB::rollBack();
                return back()->with('error', 'Tidak ada perubahan jumlah yang bisa diusulkan.');
            }

            DB::commit();
            return back()->with('success', 'Usulan perubahan bahan berhasil dikirim ke Admin.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal mengirim usulan: ' . $e->getMessage());
        }
    }

    // ==========================================================
    // AREA ADMIN
    // ==========================================================
    public function indexAdmin(Request $request)
    {
        $title  = 'Kelola Invoice';
        $search = $request->get('search');
        $status = $request->get('status', 'semua');

        $invoices = Invoice::with('peminjam', 'praktikum')
            ->when($search, function ($q) use ($search) {
                $q->where(function ($qq) use ($search) {
                    $qq->where('kode_invoice', 'like', "%{$search}%")
                       ->orWhereHas('peminjam', fn($qp) => $qp->where('nama', 'like', "%{$search}%"));
                });
            })
            ->when($status !== 'semua', fn($q) => $q->where('status', $status))
            ->latest()->paginate(10)->withQueryString();

        return view('components.admin.invoice.index', compact('title', 'invoices', 'search', 'status'));
    }

    public function showAdmin($id)
    {
        $title = 'Detail Invoice';
        $invoice = Invoice::with(['peminjam', 'praktikum', 'peminjamanAlat.alat', 'pemakaianBahan.bahan'])->findOrFail($id);
        return view('components.admin.invoice.show', compact('title', 'invoice'));
    }
}