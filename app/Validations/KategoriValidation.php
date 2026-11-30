<?php

namespace App\Validations;

class KategoriValidation
{
    public static function store(): array
    {
        return [
            'nama' => ['required', 'string', 'max:255'],
           
        ];
    }

    public static function update(): array
    {
        return [
            'nama' => ['required', 'string', 'max:255'],
        ];
    }

    public static function messages(): array
    {
        return [
            'nama.required' => 'Nama kategori wajib diisi.',
            'nama.max'      => 'Nama kategori maksimal 255 karakter.',
        ];
    }
}