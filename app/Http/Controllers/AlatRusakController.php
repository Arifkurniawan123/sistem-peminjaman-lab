<?php

namespace App\Http\Controllers;

use App\Models\Alat;
use App\Models\Peminjaman;
use App\Validations\AlatRusakValidation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AlatRusakController extends Controller
{
    /**
     * Daftar alat rusak: siapa yang merusak, berapa unit, dan sudah diganti atau belum.
     */
    public function index(Request $request)
    {
        $title = 'Alat Rusak & Ganti Rugi';

        $filter = $request->get('filter', 'belum');
        if (!in_array($filter, ['belum', 'sudah', 'semua'], true)) {
            $filter = 'belum';
        }

        $search = trim((string) $request->get('search', ''));

        $query = Peminjaman::with(['peminjam', 'alat.ukuran', 'invoice', 'praktikum'])
            ->where('jumlah_rusak', '>', 0);

        if ($filter === 'belum') {
            $query->whereColumn('jumlah_diganti', '<', 'jumlah_rusak');
        } elseif ($filter === 'sudah') {
            $query->whereColumn('jumlah_diganti', '>=', 'jumlah_rusak');
        }

        if ($search !== '') {
            $like = "%{$search}%";
            $query->where(function ($q) use ($like) {
                $q->whereHas('peminjam', fn ($p) => $p->where('nama', 'like', $like)->orWhere('identitas', 'like', $like))
                  ->orWhereHas('alat', fn ($a) => $a->where('nama_alat', 'like', $like))
                  ->orWhereHas('invoice', fn ($i) => $i->where('kode_invoice', 'like', $like));
            });
        }

        $items = $query->latest('updated_at')->paginate(15)->withQueryString();

        // Ringkasan (dihitung di PHP supaya aman dari selisih kolom UNSIGNED di MySQL)
        $semua = Peminjaman::where('jumlah_rusak', '>', 0)->get(['jumlah_rusak', 'jumlah_diganti']);
        $ringkasan = [
            'belum'   => $semua->sum(fn ($p) => max(0, (int) $p->jumlah_rusak - (int) $p->jumlah_diganti)),
            'diganti' => (int) $semua->sum('jumlah_diganti'),
        ];

        return view('components.admin.alat-rusak.index',
            compact('title', 'items', 'filter', 'search', 'ringkasan'));
    }

    /**
     * Peminjam sudah mengganti (bayar) alat yang rusak:
     *  - jumlah_diganti bertambah
     *  - alat yang tadinya rusak dianggap BAIK dan masuk lagi ke stok alat
     *  - kondisi terakhir (dipakai di laporan) jadi 'baik' kalau semua sudah diganti
     */
    public function ganti(Request $request, $id)
    {
        // ⬅️ Pakai AlatRusakValidation
        $data = $request->validate(
            AlatRusakValidation::ganti(),
            AlatRusakValidation::messages()
        );

        $jumlah = (int) $data['jumlah_diganti'];

        try {
            $pesan = DB::transaction(function () use ($id, $jumlah, $data) {
                // Kunci baris supaya klik ganda tidak menambah stok dua kali
                $p = Peminjaman::with(['alat', 'peminjam'])->lockForUpdate()->findOrFail($id);

                $belum = $p->jumlahBelumDiganti();

                if ($belum < 1) {
                    throw new \DomainException('Semua alat rusak pada transaksi ini sudah diganti.');
                }

                if ($jumlah > $belum) {
                    throw new \DomainException("Jumlah ganti rugi ({$jumlah}) melebihi sisa alat yang belum diganti ({$belum}).");
                }

                // Masuk ke stok alat
                Alat::where('id', $p->alat_id)->increment('stok', $jumlah);

                $p->jumlah_diganti += $jumlah;
                $p->kondisi_kembali = $p->adaRusakBelumDiganti() ? 'rusak' : 'baik';

                if (!empty($data['catatan'])) {
                    $baris = '[' . now()->format('d/m/Y') . ' ganti rugi ' . $jumlah . ' unit] ' . $data['catatan'];
                    $p->keterangan = $p->keterangan ? $p->keterangan . "\n" . $baris : $baris;
                }

                $p->save();

                $nama  = $p->alat->nama_alat ?? 'Alat';
                $siapa = $p->peminjam->nama ?? 'peminjam';

                return "{$jumlah} unit {$nama} dari {$siapa} ditandai sudah diganti dan masuk kembali ke stok.";
            });
        } catch (\DomainException $e) {
            // Menangkap error stok/logika bisnis (misal: lebih dari sisa)
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', $pesan);
    }

    public function updatePerusak(Request $request, $id)
    {
        // ⬅️ Pakai AlatRusakValidation
        $data = $request->validate(
            AlatRusakValidation::updatePerusak(),
            AlatRusakValidation::messages()
        );

        $peminjaman = Peminjaman::findOrFail($id);
        $peminjaman->update(['perusak' => $data['perusak']]);

        return back()->with('success', 'Nama perusak berhasil diperbarui.');
    }
}