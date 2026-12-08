<?php

namespace App\Http\Controllers;

use App\Models\Bahan;
use App\Models\Kategori;
use App\Models\Satuan;
use App\Validations\BahanValidation;
use Illuminate\Http\Request;

class BahanController extends Controller
{
    public function index(Request $request)
    {
        $title  = 'Data Bahan';
        $search = $request->input('search');

        $bahans = Bahan::when($search, function ($query, $search) {
            return $query->whereLike('nama_bahan', '%' . $search . '%')
             ->orWhere('merk', 'like', '%' . $search . '%');
        })
            ->orderBy('nama_bahan', 'asc') 
            ->paginate(10)
            ->withQueryString();

        return view('components.admin.bahan.index', compact('title', 'bahans', 'search'));
    }

    public function create()
    {
        $title     = 'Tambah Bahan';
        $satuans   = Satuan::bahan()->orderBy('nama', 'asc')->pluck('nama');

        return view('components.admin.bahan.create', compact('title', 'satuans'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate(
            BahanValidation::store(),
            BahanValidation::messages()
        );

        $count = 0;
        foreach ($validated['items'] as $item) {
            Bahan::create([
                'nama_bahan'    => $item['nama_bahan'],
                'merk'      => $item['merk'] ?? null,
                'stok'          => $item['stok'] ?? 0,
                'stok_botol'    => $item['stok_botol'] ?? 0,
                'isi_per_botol' => $item['isi_per_botol'] ?? 0,
                'satuan'        => $item['satuan'] ?? null,
            ]);
            $count++;
        }

        return redirect()->route('admin.bahan')->with('success', "{$count} data bahan berhasil ditambahkan.");
    }

    public function edit($id)
    {
        $title     = 'Edit Bahan';
        $bahan     = Bahan::findOrFail($id);
        $satuans   = Satuan::bahan()->orderBy('nama', 'asc')->pluck('nama');

        return view('components.admin.bahan.edit', compact('title', 'bahan', 'satuans'));
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate(
            BahanValidation::update(),
            BahanValidation::messages()
        );

        Bahan::findOrFail($id)->update([
            'nama_bahan'    => $validated['nama_bahan'],
            'merk'      => $validated['merk'] ?? null,
            'stok'          => $validated['stok'] ?? 0,
            'stok_botol'    => $validated['stok_botol'] ?? 0,
            'isi_per_botol' => $validated['isi_per_botol'] ?? 0,
            'satuan'        => $validated['satuan'] ?? null,
        ]);

        return redirect()->route('admin.bahan')->with('success', 'Data bahan berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $bahan = Bahan::findOrFail($id);

        // ⬅️ CEK RELASI TRANSAKSI
        if ($bahan->pemakaianBahan()->exists()) {
            return back()->with('error', "Bahan \"{$bahan->nama_bahan}\" tidak bisa dihapus karena sudah memiliki riwayat pemakaian.");
        }

        $nama = $bahan->nama_bahan;
        $bahan->delete();

        return redirect()->route('admin.bahan')->with('success', "Bahan \"{$nama}\" berhasil dihapus.");
    }
}