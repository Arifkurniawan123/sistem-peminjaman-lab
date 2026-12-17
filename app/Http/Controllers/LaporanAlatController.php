<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Praktikum;
use App\Models\Peminjaman;
use App\Exports\LaporanAlatExport;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Facades\Excel;

class LaporanAlatController extends Controller
{
    private function getItems($praktikumId, $bulan, $tahun)
    {
        $query = Peminjaman::with(['alat.ukuran', 'peminjam', 'praktikum'])
            ->whereIn('status', ['dipinjam', 'sebagian', 'dikembalikan'])
            ->whereMonth('tanggal_pinjam', $bulan)
            ->whereYear('tanggal_pinjam', $tahun);

        // Kalau bukan 'all', filter praktikum
        if ($praktikumId !== 'all' && $praktikumId !== null) {
            $query->where('praktikum_id', $praktikumId);
        }

        return $query->get()
            ->groupBy(fn($p) => $p->praktikum_id . '|' . $p->alat_id)   // group per praktikum + alat
            ->map(function ($group) {
                $first  = $group->first();
                $alat   = $first->alat;
                $praktikum = $first->praktikum;

                $peminjamList = $group->pluck('peminjam.nama')->unique()->implode(', ');
                $belumGanti   = $group->sum(fn($p) => $p->jumlahBelumDiganti());

                return [
                    'praktikum'   => $praktikum->nama ?? '-',
                    'peminjam'    => $peminjamList,
                    'nama_alat'   => $alat->nama_alat ?? '-',
                    'kategori'    => $alat->kategori ?? '-',
                    'ukuran'      => optional($alat->ukuran)->nama ?? '-',
                    'satuan'      => $alat->satuan ?? '-',
                    'kondisi'     => $belumGanti > 0
                        ? 'rusak'
                        : ($first->kondisi_kembali ?? 'Sedang Dipinjam'),
                    'jumlah'      => $group->sum('jumlah'),
                    'rusak'       => $group->sum('jumlah_rusak'),
                    'diganti'     => $group->sum('jumlah_diganti'),
                    'belum_diganti' => $belumGanti,
                ];
            })
            ->values();
    }
    public function index(Request $request)
    {
        $title = 'Laporan Peminjaman Alat';

        $praktikums  = Praktikum::orderBy('nama')->get();
        $praktikumId = $request->get('praktikum_id', $praktikums->first()->id ?? null);
        $praktikum   = ($praktikumId && $praktikumId !== 'all')
            ? Praktikum::find($praktikumId)
            : null;

        $bulan = $request->get('bulan', date('m'));
        $tahun = $request->get('tahun', date('Y'));

        $items = $praktikumId ? $this->getItems($praktikumId, $bulan, $tahun) : collect();

        return view(
            'components.admin.laporan.alat',
            compact('title', 'praktikums', 'praktikumId', 'praktikum', 'items', 'bulan', 'tahun')
        );
    }
    public function export(Request $request)
    {
        $praktikumId = $request->get('praktikum_id');
        $bulan = $request->get('bulan', date('m'));
        $tahun = $request->get('tahun', date('Y'));

        if ($praktikumId === 'all') {
            $namaPraktikum = 'Semua Praktikum';
            $slug = 'semua-praktikum';
        } else {
            $praktikum = Praktikum::find($praktikumId);
            if (!$praktikum) {
                return back()->with('error', 'Praktikum tidak ditemukan.');
            }
            $namaPraktikum = $praktikum->nama;
            $slug = Str::slug($praktikum->nama);
        }

        $items = $this->getItems($praktikumId, $bulan, $tahun)->toArray();

        $periode = Carbon::create((int) $tahun, (int) $bulan, 1)
            ->locale('id')
            ->translatedFormat('F Y');

        $namaAdmin = Auth::user()->name;
        $namaFile = 'laporan-alat-' . $slug . "-{$bulan}-{$tahun}.xlsx";

        return Excel::download(
            new LaporanAlatExport($items, $namaPraktikum, $periode, $namaAdmin),
            $namaFile
        );
    }
}
