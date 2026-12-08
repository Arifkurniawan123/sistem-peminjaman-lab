<?php

namespace App\Validations;

class AlatRusakValidation
{
    /**
     * Validasi saat Admin mencatat ganti rugi alat.
     */
    public static function ganti(): array
    {
        return [
            // Jumlah yang diganti harus angka bulat (karena alat tidak bisa setengah unit)
            'jumlah_diganti' => 'required|integer|min:1',
            // Catatan boleh kosong, maksimal 255 karakter
            'catatan'        => 'nullable|string|max:255',
        ];
    }

    /**
     * Validasi saat Admin mengubah nama perusak.
     */
    public static function updatePerusak(): array
    {
        return [
            'perusak' => 'required|string|max:255',
        ];
    }

    /**
     * Pesan Error dalam Bahasa Indonesia.
     */
    public static function messages(): array
    {
        return [
            // ===== GANTI RUGI =====
            'jumlah_diganti.required' => 'Jumlah ganti rugi wajib diisi.',
            'jumlah_diganti.integer'  => 'Jumlah ganti rugi harus berupa bilangan bulat (tidak boleh desimal).',
            'jumlah_diganti.min'      => 'Jumlah ganti rugi minimal 1.',
            'catatan.max'             => 'Catatan terlalu panjang (maksimal 255 karakter).',

            // ===== UPDATE PERUSAK =====
            'perusak.required' => 'Nama perusak wajib diisi.',
            'perusak.string'   => 'Nama perusak harus berupa teks.',
            'perusak.max'      => 'Nama perusak terlalu panjang (maksimal 255 karakter).',
        ];
    }
}