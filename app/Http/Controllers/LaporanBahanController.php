<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Praktikum;
use App\Models\Pemakaian;
use App\Exports\LaporanBahanExport;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Facades\Excel;

class LaporanBahanController extends Controller
{
    private function getItems($praktikumId, $bulan, $tahun)
    {
        $query = Pemakaian::with(['bahan', 'peminjam', 'praktikum'])
            ->where('status', 'diserahkan')
            ->whereMonth('tanggal_pakai', $bulan)
            ->whereYear('tanggal_pakai', $tahun);

        if ($praktikumId !== 'all' && $praktikumId !== null) {
            $query->where('praktikum_id', $praktikumId);
        }

        return $query->get()
            ->groupBy(fn($p) => $p->praktikum_id . '|' . $p->bahan_id)
            ->map(function ($group) {
                $first = $group->first();
                $bahan = $first->bahan;
                $praktikum = $first->praktikum;

                $peminjamList = $group->pluck('peminjam.nama')->unique()->implode(', ');

                return [
                    'praktikum'  => $praktikum->nama ?? '-',
                    'peminjam'   => $peminjamList,
                    'nama_bahan' => $bahan->nama_bahan ?? '-',
                    'merk'       => $bahan->merk ?? '-',
                    'satuan'     => $bahan->satuan ?? '',
                    'jumlah'     => round((float) $group->sum('jumlah'), 4),
                ];
            })
            ->values();
    }
    public function index(Request $request)
    {
        $title = 'Laporan Pemakaian Bahan';

        $praktikums  = Praktikum::orderBy('nama')->get();
        $praktikumId = $request->get('praktikum_id', $praktikums->first()->id ?? null);
        $praktikum   = ($praktikumId && $praktikumId !== 'all')
            ? Praktikum::find($praktikumId)
            : null;

        $bulan = $request->get('bulan', date('m'));
        $tahun = $request->get('tahun', date('Y'));

        $items = $praktikumId ? $this->getItems($praktikumId, $bulan, $tahun) : collect();

        return view(
            'components.admin.laporan.bahan',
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
        $namaFile = 'laporan-bahan-' . $slug . "-{$bulan}-{$tahun}.xlsx";

        return Excel::download(
            new LaporanBahanExport($items, $namaPraktikum, $periode, $namaAdmin),
            $namaFile
        );
    }
}
