<?php

namespace App\Validations;

class BahanValidation
{
    public static function store(): array
    {
        return [
            'items'                 => ['required', 'array', 'min:1'],
            'items.*.nama_bahan'    => ['required', 'string', 'max:255'],
            'items.*.merk'          => ['nullable', 'string', 'max:255'],
            'items.*.stok'          => ['required', 'numeric', 'min:0'], 
            'items.*.stok_botol'    => ['nullable', 'integer', 'min:0'], 
            'items.*.isi_per_botol' => [
                'nullable', 'numeric', 'min:0', 
                function ($attribute, $value, $fail) {
                    $index = explode('.', $attribute)[1];
                    $botol = (float) request()->input("items.$index.stok_botol", 0);

                    if ($botol > 0 && (float) $value <= 0) {
                        $fail('Isi per botol wajib diisi (lebih dari 0, boleh desimal) jika jumlah botol lebih dari 0.');
                    }
                },
            ],
            'items.*.satuan'        => ['required', 'string', 'max:50'],
        ];
    }

    public static function update(): array
    {
        return [
            'nama_bahan'    => ['required', 'string', 'max:255'],
            'merk'          => ['nullable', 'string', 'max:255'],
            'stok'          => ['required', 'numeric', 'min:0'], 
            'stok_botol'    => ['nullable', 'integer', 'min:0'], 
            'isi_per_botol' => [
                'nullable', 'numeric', 'min:0', 
                function ($attribute, $value, $fail) {
                    $botol = (float) request()->input('stok_botol', 0);

                    if ($botol > 0 && (float) $value <= 0) {
                        $fail('Isi per botol wajib diisi (lebih dari 0, boleh desimal) jika jumlah botol lebih dari 0.');
                    }
                },
            ],
            'satuan'        => ['required', 'string', 'max:50'],
        ];
    }

    public static function messages(): array
    {
        return [
            'items.required'                 => 'Minimal harus ada 1 baris bahan.',
            'items.*.nama_bahan.required'    => 'Nama bahan wajib diisi.',
            'items.*.stok.required'          => 'Stok sisa wajib diisi.',
            'items.*.stok.numeric'           => 'Stok sisa harus berupa angka (boleh desimal).',
            'items.*.stok_botol.integer'     => 'Jumlah botol harus bilangan bulat (botol utuh).',
            'items.*.isi_per_botol.numeric'  => 'Isi per botol harus berupa angka (boleh desimal).',
            'items.*.satuan.required'        => 'Satuan wajib dipilih.',

            'nama_bahan.required'            => 'Nama bahan wajib diisi.',
            'stok.required'                  => 'Stok sisa wajib diisi.',
            'stok.numeric'                   => 'Stok sisa harus berupa angka (boleh desimal).',
            'stok_botol.integer'             => 'Jumlah botol harus bilangan bulat (botol utuh).',
            'isi_per_botol.numeric'          => 'Isi per botol harus berupa angka (boleh desimal).',
            'satuan.required'                => 'Satuan wajib dipilih.',
        ];
    }
}