<?php

namespace App\Validations;

class SatuanValidation
{
    public static function store(): array
    {
        return [
            'nama' => ['required', 'string', 'max:255'],
            'tipe' => ['required', 'in:alat,bahan'],
        ];
    }

    public static function update(): array
    {
        return [
            'nama' => ['required', 'string', 'max:255'],
            'tipe' => ['required', 'in:alat,bahan'],
        ];
    }

    public static function messages(): array
    {
        return [
            'nama.required' => 'Nama satuan wajib diisi.',
            'nama.max'      => 'Nama satuan maksimal 255 karakter.',
            'tipe.required' => 'Tipe satuan wajib dipilih.',
            'tipe.in'       => 'Tipe satuan tidak valid.',
        ];
    }
}