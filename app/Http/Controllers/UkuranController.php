<?php

namespace App\Http\Controllers;

use App\Models\Ukuran;
use App\Validations\UkuranValidation;
use Illuminate\Http\Request;

class UkuranController extends Controller
{
    public function index(Request $request)
    {
        $title = 'Data Ukuran';
        $search = $request->input('search');

        $ukurans = Ukuran::when($search, function ($query, $search) {
            return $query->where('nama', 'like', '%' . $search . '%');
        })
            ->orderBy('nama', 'asc') // <-- Urut Abjad A-Z
            ->paginate(10)
            ->withQueryString();

        return view('components.admin.ukuran.index', compact('title', 'ukurans', 'search'));
    }

    public function create()
    {
        $title = 'Tambah Ukuran';

        return view('components.admin.ukuran.create', compact('title'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate(
            UkuranValidation::store(),
            UkuranValidation::messages()
        );

        Ukuran::create($validated); // <-- Spasi dihapus

        return redirect()->route('admin.ukuran')->with('success', 'Data ukuran berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $title  = 'Edit Ukuran';
        $ukuran = Ukuran::findOrFail($id);

        return view('components.admin.ukuran.edit', compact('title', 'ukuran'));
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate(
            UkuranValidation::update(),
            UkuranValidation::messages()
        );

        Ukuran::findOrFail($id)->update($validated);

        return redirect()->route('admin.ukuran')->with('success', 'Data ukuran berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $ukuran = Ukuran::findOrFail($id);
        $nama = $ukuran->nama;
        $ukuran->delete();

        return redirect()->route('admin.ukuran')->with('success', "Ukuran \"{$nama}\" berhasil dihapus.");
    }
}