<?php

namespace App\Validations;

class AlatValidation
{
  public static function store(): array
{
    return [
        'items'                 => ['required', 'array', 'min:1'],
        'items.*.nama_alat'     => ['required', 'string', 'max:255'],
        'items.*.kategori'      => ['nullable', 'string', 'max:255'], 
        'items.*.stok'          => ['required', 'integer', 'min:0'],  
        'items.*.satuan'        => ['required', 'string', 'max:50'], 
        'items.*.ukuran_id'     => ['required', 'exists:ukuran,id'],  
    ];
}

public static function update(): array
{
    return [
        'nama_alat' => ['required', 'string', 'max:255'],
        'kategori'  => ['nullable', 'string', 'max:255'],
        'stok'      => ['required', 'integer', 'min:0'],
        'satuan'    => ['required', 'string', 'max:50'],
        'ukuran_id' => ['required', 'exists:ukuran,id'],
    ];
}
     public static function messages(): array
    {
        return [
            'items.required'              => 'Minimal harus ada 1 baris alat.',
            'items.min'                   => 'Minimal harus ada 1 baris alat.',
            
            // Pesan untuk Create (Banyak Baris)
            'items.*.nama_alat.required'  => 'Nama alat wajib diisi.',
            'items.*.nama_alat.max'       => 'Nama alat maksimal 255 karakter.',
            'items.*.stok.required'       => 'Stok wajib diisi.',         // <-- Tambah ini
            'items.*.stok.integer'        => 'Stok harus berupa angka.',
            'items.*.stok.min'            => 'Stok tidak boleh negatif.',
            'items.*.satuan.required'     => 'Satuan wajib dipilih.',     // <-- Tambah ini
            'items.*.ukuran_id.required'  => 'Ukuran wajib dipilih.',     // <-- Tambah ini
            'items.*.ukuran_id.exists'    => 'Ukuran yang dipilih tidak valid.',

            // Pesan untuk Edit (Satu Baris)
            'nama_alat.required'          => 'Nama alat wajib diisi.',
            'stok.required'               => 'Stok wajib diisi.',         // <-- Tambah ini
            'stok.integer'                => 'Stok harus berupa angka.',
            'stok.min'                    => 'Stok tidak boleh negatif.',
            'satuan.required'             => 'Satuan wajib dipilih.',     // <-- Tambah ini
            'ukuran_id.required'          => 'Ukuran wajib dipilih.',     // <-- Tambah ini
            'ukuran_id.exists'            => 'Ukuran yang dipilih tidak valid.',
        ];
    }
}