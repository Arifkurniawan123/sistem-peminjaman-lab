<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Validations\KategoriValidation;
use Illuminate\Http\Request;

class KategoriController extends Controller
{
    public function index(Request $request)
    {
        $title = 'Data Kategori';
        $search = $request->input('search');

        $kategoris = Kategori::when($search, function ($query, $search) {
                return $query->where('nama', 'like', '%' . $search . '%');
            })
            ->orderBy('nama', 'asc')
            ->paginate(10)
            ->withQueryString();

        return view('components.admin.kategori.index', compact('title', 'kategoris', 'search'));
    }

    public function create()
    {
        $title = 'Tambah Kategori';
        return view('components.admin.kategori.create', compact('title'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate(
            KategoriValidation::store(),
            KategoriValidation::messages()
        );

        Kategori::create($validated);
        return redirect()->route('admin.kategori')->with('success', 'Data kategori berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $title    = 'Edit Kategori';
        $kategori = Kategori::findOrFail($id);

        return view('components.admin.kategori.edit', compact('title', 'kategori'));
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate(
            KategoriValidation::update(),
            KategoriValidation::messages()
        );

        Kategori::findOrFail($id)->update($validated);
        return redirect()->route('admin.kategori')->with('success', 'Data kategori berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $kategori = Kategori::findOrFail($id);
        $nama = $kategori->nama;
        $kategori->delete();

        return redirect()->route('admin.kategori')->with('success', "Kategori \"{$nama}\" berhasil dihapus.");
    }
}