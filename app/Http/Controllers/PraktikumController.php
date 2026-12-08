<?php

namespace App\Http\Controllers;

use App\Models\Praktikum;
use App\Validations\PraktikumValidation;
use Illuminate\Http\Request;

class PraktikumController extends Controller
{
    public function index(Request $request)
    {
        $title = 'Data Praktikum';
        $search = $request->input('search');

        $praktikums = Praktikum::when($search, function ($query, $search) {
                // Gunakan whereRaw LOWER agar case-insensitive (MySQL & PostgreSQL)
                return $query->whereRaw('LOWER(nama) LIKE ?', ['%' . strtolower($search) . '%']);
            })
            ->orderBy('nama', 'asc')
            ->paginate(10)
            ->withQueryString();

        return view('components.admin.praktikum.index', compact('title', 'praktikums', 'search'));
    }

    public function create()
    {
        $title = 'Tambah Praktikum';

        return view('components.admin.praktikum.create', compact('title'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate(
            PraktikumValidation::store(),
            PraktikumValidation::messages()
        );

        Praktikum::create($validated);

        return redirect()->route('admin.praktikum')->with('success', 'Data praktikum berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $title     = 'Edit Praktikum';
        $praktikum = Praktikum::findOrFail($id);

        return view('components.admin.praktikum.edit', compact('title', 'praktikum'));
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate(
            PraktikumValidation::update(),
            PraktikumValidation::messages()
        );

        Praktikum::findOrFail($id)->update($validated);

        return redirect()->route('admin.praktikum')->with('success', 'Data praktikum berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $praktikum = Praktikum::findOrFail($id);

        // ⬅️ CEK RELASI TRANSAKSI
        if ($praktikum->peminjamanAlat()->exists() || $praktikum->pemakaianBahan()->exists()) {
            return back()->with('error', "Praktikum \"{$praktikum->nama}\" tidak bisa dihapus karena masih digunakan dalam transaksi.");
        }

        // Cek di tabel peminjam juga
        if (\App\Models\Peminjam::where('praktikum_id', $id)->exists()) {
            return back()->with('error', "Praktikum \"{$praktikum->nama}\" tidak bisa dihapus karena masih terdaftar pada data peminjam.");
        }

        $nama = $praktikum->nama;
        $praktikum->delete();

        return redirect()->route('admin.praktikum')->with('success', "Praktikum \"{$nama}\" berhasil dihapus.");
    }
}