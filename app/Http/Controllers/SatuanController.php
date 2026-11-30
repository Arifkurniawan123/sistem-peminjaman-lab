<?php

namespace App\Http\Controllers;

use App\Models\Satuan;
use App\Validations\SatuanValidation;
use Illuminate\Http\Request;

class SatuanController extends Controller
{
    public function index(Request $request)
    {
        $title = 'Data Satuan';
        $search = $request->input('search');

        $satuans = Satuan::when($search, function ($query, $search) {
            return $query->where('nama', 'like', '%' . $search . '%');
        })
            ->orderBy('nama', 'asc') // <-- Urut Abjad A-Z
            ->paginate(10)
            ->withQueryString();

        return view('components.admin.satuan.index', compact('title', 'satuans', 'search'));
    }

    public function create()
    {
        $title = 'Tambah Satuan';

        return view('components.admin.satuan.create', compact('title'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate(
            SatuanValidation::store(),
            SatuanValidation::messages()
        );

        Satuan::create($validated); // <-- Spasi dihapus

        return redirect()->route('admin.satuan')->with('success', 'Data satuan berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $title  = 'Edit Satuan';
        $satuan = Satuan::findOrFail($id);

        return view('components.admin.satuan.edit', compact('title', 'satuan'));
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate(
            SatuanValidation::update(),
            SatuanValidation::messages()
        );

        Satuan::findOrFail($id)->update($validated);

        return redirect()->route('admin.satuan')->with('success', 'Data satuan berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $satuan = Satuan::findOrFail($id);
        $nama = $satuan->nama;
        $satuan->delete();

        return redirect()->route('admin.satuan')->with('success', "Satuan \"{$nama}\" berhasil dihapus.");
    }
}