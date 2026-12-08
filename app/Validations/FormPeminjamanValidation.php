<?php

namespace App\Validations;

use App\Models\Alat;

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
            
            // Validasi Alat
            'items_alat.*.alat_id' => ['nullable', 'exists:alat,id'],
            'items_alat.*.jumlah'  => [
                'nullable', 
                'integer', 
                'min:1',
                // ⬅️ Cek Stok Real-time saat validasi
                function ($attribute, $value, $fail) {
                    // Ambil index ke-berapa dari string "items_alat.0.jumlah"
                    $index = explode('.', $attribute)[1];
                    $alatId = request()->input("items_alat.{$index}.alat_id");
                    
                    if ($alatId && $value) {
                        $alat = Alat::find($alatId);
                        if ($alat && $value > $alat->stok) {
                            $fail("Stok alat \"{$alat->nama_alat}\" tidak mencukupi (Tersedia: {$alat->stok}).");
                        }
                    }
                }
            ],

            // Validasi Bahan
            'items_bahan.*.bahan_id' => ['nullable', 'exists:bahan,id'],
        ];
    }

    public static function messages(): array
    {
        return [
            'tipe.required'                 => 'Tipe peminjam wajib dipilih.',
            'nama.required'                 => 'Nama lengkap wajib diisi.',
            'identitas.required'            => 'NIM / NIP / ID wajib diisi.',
            'prodi_instansi.required'       => 'Prodi / Institusi wajib diisi.',
            'no_hp.required'                => 'No. HP wajib diisi.',
            'praktikum_id.required'         => 'Praktikum wajib dipilih.',
            'items_alat.*.alat_id.exists'   => 'Alat yang dipilih tidak valid.',
            'items_alat.*.jumlah.min'       => 'Jumlah alat minimal 1.',
            'items_bahan.*.bahan_id.exists' => 'Bahan yang dipilih tidak valid.',
        ];
    }
}