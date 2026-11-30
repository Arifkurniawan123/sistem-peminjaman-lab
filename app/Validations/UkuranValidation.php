<?php

namespace App\Validations;

class UkuranValidation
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
            'nama.required' => 'Nama ukuran wajib diisi.',
            'nama.max'      => 'Nama ukuran maksimal 255 karakter.',
        ];
    }
}