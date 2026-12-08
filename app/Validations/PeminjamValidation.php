<?php

namespace App\Validations;

use Illuminate\Validation\Rule;

class PeminjamValidation
{
    public static function store(): array
    {
        return [
            'nama'           => ['required', 'string', 'max:255'],
            'tipe'           => ['required', 'in:mahasiswa,dosen,peneliti'],
            'identitas'      => ['required', 'string', 'max:50', 'unique:peminjam,identitas'],
            'prodi_instansi' => ['required', 'string', 'max:255'],
            'no_hp'          => ['nullable', 'string', 'max:20'],
            'praktikum_id'   => ['required', 'exists:praktikum,id'], 
        ];
    }

    public static function update(): array
    {
        return [
            'nama'           => ['required', 'string', 'max:255'],
            'tipe'           => ['required', 'in:mahasiswa,dosen,peneliti'],
            'identitas'      => ['required', 'string', 'max:50', Rule::unique('peminjam', 'identitas')->ignore(request()->route('id'))],
            'prodi_instansi' => ['required', 'string', 'max:255'],
            'no_hp'          => ['nullable', 'string', 'max:20'],
            'praktikum_id'   => ['required', 'exists:praktikum,id'],
        ];
    }

    public static function messages(): array
    {
        return [
            'nama.required'           => 'Nama peminjam wajib diisi.',
            'tipe.required'           => 'Tipe peminjam wajib dipilih.',
            'identitas.required'      => 'NIM wajib diisi.',
            'identitas.unique'        => 'NIM ini sudah terdaftar di sistem.',
            'praktikum_id.required'   => 'Praktikum wajib dipilih.',
            'praktikum_id.exists'     => 'Praktikum yang dipilih tidak valid.',
            'prodi_instansi.required' => 'Prodi / Institusi wajib diisi.',
        ];
    }
}