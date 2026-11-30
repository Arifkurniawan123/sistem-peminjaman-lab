<?php

namespace App\Http\Controllers;

use App\Models\Peminjam;
use App\Models\Praktikum;
use App\Validations\PeminjamValidation;
use Illuminate\Http\Request;

class PeminjamController extends Controller
{
    public function index(Request $request)
    {
        $title  = 'Data Peminjam';
        $search = $request->input('search');
        $tipe   = $request->input('tipe');

        $peminjams = Peminjam::with(['invoiceTerakhir.praktikum', 'praktikum'])
            ->when($search, function ($query, $search) {
                return $query->where(function ($q) use ($search) {
                    $q->where('nama', 'like', '%' . $search . '%')
                      ->orWhereHas('invoiceTerakhir.praktikum', function ($qp) use ($search) {
                          $qp->where('nama', 'like', '%' . $search . '%');
                      })
                      ->orWhereHas('praktikum', function ($qp) use ($search) {
                          $qp->where('nama', 'like', '%' . $search . '%');
                      });
                });
            })
            ->when($tipe, function ($query, $tipe) {
                return $query->where('tipe', $tipe);
            })
            ->orderBy('nama', 'asc') // <-- Urut Abjad A-Z
            ->paginate(10)
            ->withQueryString();

        return view('components.admin.peminjam.index', compact('title', 'peminjams', 'search', 'tipe'));
    }

    public function create()
    {
        $title      = 'Tambah Peminjam';
        $praktikums = Praktikum::orderBy('nama', 'asc')->get();

        return view('components.admin.peminjam.create', compact('title', 'praktikums'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate(
            PeminjamValidation::store(),
            PeminjamValidation::messages()
        );

        Peminjam::create($validated);

        return redirect()->route('admin.peminjam')->with('success', 'Data peminjam berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $title      = 'Edit Peminjam';
        $peminjam   = Peminjam::findOrFail($id);
        $praktikums = Praktikum::orderBy('nama', 'asc')->get();

        return view('components.admin.peminjam.edit', compact('title', 'peminjam', 'praktikums'));
    }

       public function update(Request $request, $id)
    {
        $validated = $request->validate(
            PeminjamValidation::update(),
            PeminjamValidation::messages()
        );

        $peminjam = Peminjam::findOrFail($id);
        $peminjam->update($validated);
        
        if ($peminjam->invoiceTerakhir) {
            $peminjam->invoiceTerakhir->update([
                'praktikum_id' => $validated['praktikum_id']
            ]);
        }

        return redirect()->route('admin.peminjam')->with('success', 'Data peminjam berhasil diperbarui.');
    }
    public function destroy($id)
    {
        $peminjam = Peminjam::findOrFail($id);
        $nama     = $peminjam->nama;
        $peminjam->delete();

        return redirect()->route('admin.peminjam')->with('success', "Peminjam \"{$nama}\" berhasil dihapus.");
    }
}