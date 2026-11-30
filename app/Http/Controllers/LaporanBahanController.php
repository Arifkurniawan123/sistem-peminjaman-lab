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
        return Pemakaian::with(['bahan', 'peminjam'])
            ->where('praktikum_id', $praktikumId)
            ->where('status', 'diserahkan')
            ->whereMonth('tanggal_pakai', $bulan)
            ->whereYear('tanggal_pakai', $tahun)
            ->get()
            ->groupBy('bahan_id')
            ->map(function ($group) {
                $bahan = $group->first()->bahan;
                
                // Ambil nama peminjam unik (tanpa angka)
                $peminjamList = $group->pluck('peminjam.nama')->unique()->implode(', ');

                return [
                    'peminjam'   => $peminjamList,
                    'nama_bahan' => $bahan->nama_bahan ?? '-',
                    'merk'       => $bahan->merk ?? '-',
                    'satuan'     => $bahan->satuan ?? '',
                    'jumlah'     => round((float) $group->sum('jumlah'), 4), // bulatkan supaya tidak muncul 0.30000000000000004
                ];
            })
            ->values();
    }

    public function index(Request $request)
    {
        $title = 'Laporan Pemakaian Bahan';

        $praktikums = Praktikum::orderBy('nama')->get();
        $praktikumId = $request->get('praktikum_id', $praktikums->first()->id ?? null);
        $praktikum = $praktikumId ? Praktikum::find($praktikumId) : null;

        $bulan = $request->get('bulan', date('m'));
        $tahun = $request->get('tahun', date('Y'));

        $items = $praktikumId ? $this->getItems($praktikumId, $bulan, $tahun) : collect();

        return view('components.admin.laporan.bahan',
            compact('title', 'praktikums', 'praktikumId', 'praktikum', 'items', 'bulan', 'tahun'));
    }

    public function export(Request $request)
    {
        $praktikumId = $request->get('praktikum_id');
        $bulan = $request->get('bulan', date('m'));
        $tahun = $request->get('tahun', date('Y'));

        $praktikum = Praktikum::find($praktikumId);
        if (!$praktikum) {
            return back()->with('error', 'Praktikum tidak ditemukan.');
        }

        $items = $this->getItems($praktikumId, $bulan, $tahun)->toArray();

        $periode = Carbon::create((int) $tahun, (int) $bulan, 1)
            ->locale('id')
            ->translatedFormat('F Y');

        $namaAdmin = Auth::user()->name;
        $namaFile = 'laporan-bahan-' . Str::slug($praktikum->nama) . "-{$bulan}-{$tahun}.xlsx";

        return Excel::download(
            new LaporanBahanExport($items, $praktikum->nama, $periode, $namaAdmin),
            $namaFile
        );
    }
}