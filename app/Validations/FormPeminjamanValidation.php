<?php

namespace App\Validations;

class FormPeminjamanValidation
{
    public static function store(): array
    {
        return [
            'tipe'           => ['required', 'in:mahasiswa,dosen,peneliti'],
            'nama'           => ['required', 'string', 'max:255'],
            'identitas'      => ['required', 'string', 'max:50'],
            'prodi_instansi' => ['required', 'string', 'max:255'], 
            'no_hp'          => ['required', 'string', 'max:20'],  
            'praktikum_id'   => ['required', 'exists:praktikum,id'],
            'keterangan'     => ['nullable', 'string', 'max:500'], 
            'items_alat'     => ['nullable', 'array'],
            'items_bahan'    => ['nullable', 'array'],
            'items_alat.*.alat_id'   => ['nullable', 'exists:alat,id'],
            'items_alat.*.jumlah'    => ['nullable', 'integer', 'min:1'],
            'items_bahan.*.bahan_id' => ['nullable', 'exists:bahan,id'],
        ];
    }

    public static function messages(): array
    {
        return [
            'tipe.required'                 => 'Tipe peminjam wajib dipilih.',
            'nama.required'                 => 'Nama lengkap wajib diisi.',
            'identitas.required'            => 'NIM / NIP / ID wajib diisi.',
            'prodi_instansi.required'       => 'Prodi / Institusi wajib diisi.', // <-- Pesan baru
            'no_hp.required'                => 'No. HP wajib diisi.',           // <-- Pesan baru
            'praktikum_id.required'         => 'Praktikum wajib dipilih.',
            'items_alat.*.alat_id.exists'   => 'Alat yang dipilih tidak valid.',
            'items_alat.*.jumlah.min'       => 'Jumlah alat minimal 1.',
            'items_bahan.*.bahan_id.exists' => 'Bahan yang dipilih tidak valid.',
        ];
    }
}
