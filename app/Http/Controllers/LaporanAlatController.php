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
        return Peminjaman::with(['alat.ukuran', 'peminjam'])
            ->where('praktikum_id', $praktikumId)
            ->whereIn('status', ['dipinjam', 'sebagian', 'dikembalikan'])
            ->whereMonth('tanggal_pinjam', $bulan)
            ->whereYear('tanggal_pinjam', $tahun)
            ->get()
            ->groupBy('alat_id')
            ->map(function ($group) {
                $alat = $group->first()->alat;
                
                // Ambil nama peminjam unik (tanpa angka)
                $peminjamList = $group->pluck('peminjam.nama')->unique()->implode(', ');

                // Alat rusak yang belum diganti (setelah diganti, kondisi kembali jadi 'baik')
                $belumGanti = $group->sum(fn ($p) => $p->jumlahBelumDiganti());

                return [
                    'peminjam'  => $peminjamList, // Pindah ke urutan pertama
                    'nama_alat' => $alat->nama_alat ?? '-',
                    'kategori'  => $alat->kategori ?? '-',
                    'ukuran'    => optional($alat->ukuran)->nama ?? '-',
                    'satuan'    => $alat->satuan ?? '-',
                    'kondisi'   => $belumGanti > 0
                        ? 'rusak'
                        : ($group->first()->kondisi_kembali ?? 'Sedang Dipinjam'),
                    'jumlah'    => $group->sum('jumlah'),
                    // Info tambahan (belum dipakai di tampilan/export lama, aman diabaikan)
                    'rusak'     => $group->sum('jumlah_rusak'),
                    'diganti'   => $group->sum('jumlah_diganti'),
                    'belum_diganti' => $belumGanti,
                ];
            })
            ->values();
    }

    public function index(Request $request)
    {
        $title = 'Laporan Peminjaman Alat';

        $praktikums = Praktikum::orderBy('nama')->get();
        $praktikumId = $request->get('praktikum_id', $praktikums->first()->id ?? null);
        $praktikum = $praktikumId ? Praktikum::find($praktikumId) : null;

        $bulan = $request->get('bulan', date('m'));
        $tahun = $request->get('tahun', date('Y'));

        $items = $praktikumId ? $this->getItems($praktikumId, $bulan, $tahun) : collect();

        return view('components.admin.laporan.alat',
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
        $namaFile = 'laporan-alat-' . Str::slug($praktikum->nama) . "-{$bulan}-{$tahun}.xlsx";

        return Excel::download(
            new LaporanAlatExport($items, $praktikum->nama, $periode, $namaAdmin),
            $namaFile
        );
    }
}