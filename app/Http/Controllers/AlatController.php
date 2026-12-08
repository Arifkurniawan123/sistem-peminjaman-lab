<?php

namespace App\Http\Controllers;

use App\Models\Alat;
use App\Models\Kategori;
use App\Models\Satuan;
use App\Models\Ukuran;
use App\Validations\AlatValidation;
use Illuminate\Http\Request;

class AlatController extends Controller
{
    public function index(Request $request)
    {
        $title = 'Data Alat';
        $search = $request->input('search');

        $alats = Alat::with('ukuran')
            ->when($search, function ($query, $search) {
                return $query->whereLike('nama_alat',  '%' . $search . '%');
            })
            ->orderBy('nama_alat', 'asc')
            ->paginate(10)
            ->withQueryString();

        return view('components.admin.alat.index', compact('title', 'alats', 'search'));
    }

    public function create()
    {
        $title     = 'Tambah Alat';
        $kategoris = Kategori::orderBy('nama', 'asc')->pluck('nama');
        $satuans   = Satuan::alat()->orderBy('nama', 'asc')->pluck('nama');
        $ukurans   = Ukuran::orderBy('nama', 'asc')->get();

        return view('components.admin.alat.create', compact('title', 'kategoris', 'satuans', 'ukurans'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate(
            AlatValidation::store(),
            AlatValidation::messages()
        );

        $count = 0;
        foreach ($validated['items'] as $item) {
            if (empty($item['nama_alat'])) {
                continue;
            }
            Alat::create([
                'nama_alat' => $item['nama_alat'],
                'kategori'  => $item['kategori'] ?? null,
                'stok'      => $item['stok'] ?? 0,
                'satuan'    => $item['satuan'] ?? null,
                'ukuran_id' => !empty($item['ukuran_id']) ? $item['ukuran_id'] : null,
            ]);
            $count++;
        }

        return redirect()->route('admin.alat')->with('success', "{$count} data alat berhasil ditambahkan.");
    }

    public function edit($id)
    {
        $title     = 'Edit Alat';
        $alat      = Alat::findOrFail($id);
        $kategoris = Kategori::orderBy('nama', 'asc')->pluck('nama');
        $satuans   = Satuan::alat()->orderBy('nama', 'asc')->pluck('nama');
        $ukurans   = Ukuran::orderBy('nama', 'asc')->get();

        return view('components.admin.alat.edit', compact('title', 'alat', 'kategoris', 'satuans', 'ukurans'));
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate(
            AlatValidation::update(),
            AlatValidation::messages()
        );

        Alat::findOrFail($id)->update([
            'nama_alat' => $validated['nama_alat'],
            'kategori'  => $validated['kategori'] ?? null,
            'stok'      => $validated['stok'] ?? 0,
            'satuan'    => $validated['satuan'] ?? null,
            'ukuran_id' => $validated['ukuran_id'] ?? null,
        ]);

        return redirect()->route('admin.alat')->with('success', 'Data alat berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $alat = Alat::findOrFail($id);

        // ⬅️ CEK RELASI TRANSAKSI
        if ($alat->peminjamanAlat()->exists()) {
            return back()->with('error', "Alat \"{$alat->nama_alat}\" tidak bisa dihapus karena sudah memiliki riwayat peminjaman.");
        }

        $nama = $alat->nama_alat;
        $alat->delete();

        return redirect()->route('admin.alat')->with('success', "Alat \"{$nama}\" berhasil dihapus.");
    }
}