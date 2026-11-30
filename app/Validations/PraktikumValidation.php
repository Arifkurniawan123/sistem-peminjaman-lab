<?php

namespace App\Validations;

class PraktikumValidation
{
    public static function store(): array
    {
        return [
            'nama'       => ['required', 'string', 'max:255'],
            'keterangan' => ['required', 'string'],
        ];
    }

    public static function update(): array
    {
        return [
            'nama'       => ['required', 'string', 'max:255'],
            'keterangan' => ['required', 'string'],
        ];
    }

    public static function messages(): array
    {
        return [
            'nama.required'       => 'Nama praktikum wajib diisi.',
            'nama.max'            => 'Nama praktikum maksimal 255 karakter.',
            'keterangan.required' => 'Keterangan wajib diisi.',
        ];
    }
}