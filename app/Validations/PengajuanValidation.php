<?php

namespace App\Validations;

class PengajuanValidation
{
    /**
     * Validasi Koreksi Jumlah oleh Admin (Alat & Bahan).
     */
    public static function updateJumlah(): array
    {
        return [
            'alat'           => 'nullable|array',
            'alat.*.id'      => 'required|exists:peminjaman_alat,id',
            'alat.*.jumlah'  => 'required|integer|min:1',

            'bahan'          => 'nullable|array',
            'bahan.*.id'     => 'required|exists:pemakaian_bahan,id',
            // min:0 karena bahan boleh 0 (belum dilaporkan)
            // numeric agar desimal (0.5, 2.75) diterima
            'bahan.*.jumlah' => 'required|numeric|min:0',
        ];
    }

    /**
     * Validasi saat Admin menerima pengembalian alat.
     */
    public static function terimaKembali(): array
    {
        return [
            'kondisi_kembali' => 'required|in:baik,rusak',
            'jumlah_kembali'  => 'nullable|integer|min:1',
            'keterangan'      => 'nullable|string|max:1000',
        ];
    }

    /**
     * Validasi saat Admin memproses usulan mahasiswa.
     */
    public static function prosesUsulan(): array
    {
        return [
            'invoice_id'       => 'required|exists:invoice,id',
            'action'           => 'required|in:setujui,tolak',
            'approve_alat_id'  => 'nullable|exists:peminjaman_alat,id',
            'approve_bahan_id' => 'nullable|exists:pemakaian_bahan,id',
            'reject_alat_id'   => 'nullable|exists:peminjaman_alat,id',
            'reject_bahan_id'  => 'nullable|exists:pemakaian_bahan,id',
        ];
    }

    /**
     * Validasi saat Mahasiswa mengusulkan perubahan bahan via Cek Order.
     */
    public static function prosesCekOrder(): array
    {
        return [
            'invoice_id'     => 'required|exists:invoice,id',
            'bahan'          => 'nullable|array',
            'bahan.*.id'     => 'required|integer|exists:pemakaian_bahan,id',
            // nullable karena input yang di-disable tidak ikut terkirim
            // numeric agar desimal (0.5, 2.75) diterima
            'bahan.*.jumlah' => 'nullable|numeric|min:0',
        ];
    }

    /**
     * Pesan Error dalam Bahasa Indonesia.
     */
    public static function messages(): array
    {
        return [
            // ===== KOREKSI JUMLAH (ALAT) =====
            'alat.*.id.required'      => 'ID alat wajib diisi.',
            'alat.*.id.exists'        => 'Data peminjaman alat tidak ditemukan di database.',
            'alat.*.jumlah.required'  => 'Jumlah alat wajib diisi.',
            'alat.*.jumlah.integer'   => 'Jumlah alat harus berupa bilangan bulat (tidak boleh desimal).',
            'alat.*.jumlah.min'       => 'Jumlah alat minimal 1.',

            // ===== KOREKSI JUMLAH (BAHAN) =====
            'bahan.*.id.required'     => 'ID bahan wajib diisi.',
            'bahan.*.id.exists'       => 'Data pemakaian bahan tidak ditemukan di database.',
            'bahan.*.jumlah.required' => 'Jumlah bahan wajib diisi.',
            'bahan.*.jumlah.numeric'  => 'Jumlah bahan harus berupa angka (boleh desimal).',
            'bahan.*.jumlah.min'      => 'Jumlah bahan tidak boleh negatif (minimal 0).',

            // ===== TERIMA KEMBALI =====
            'kondisi_kembali.required' => 'Kondisi kembali wajib dipilih (Baik/Rusak).',
            'kondisi_kembali.in'       => 'Pilihan kondisi kembali tidak valid.',
            'jumlah_kembali.integer'   => 'Jumlah yang dikembalikan harus bilangan bulat.',
            'jumlah_kembali.min'       => 'Jumlah yang dikembalikan minimal 1.',
            'keterangan.max'           => 'Keterangan terlalu panjang (maksimal 1000 karakter).',

            // ===== PROSES USULAN =====
            'invoice_id.required'     => 'Invoice wajib dilampirkan.',
            'invoice_id.exists'       => 'Invoice tidak ditemukan.',
            'action.required'         => 'Aksi (setujui/tolak) wajib dikirim.',
            'action.in'               => 'Aksi tidak valid.',
            'approve_alat_id.exists'  => 'Data usulan alat tidak ditemukan.',
            'approve_bahan_id.exists' => 'Data usulan bahan tidak ditemukan.',
            'reject_alat_id.exists'   => 'Data usulan alat tidak ditemukan.',
            'reject_bahan_id.exists'  => 'Data usulan bahan tidak ditemukan.',

            // ===== CEK ORDER (MAHASISWA) =====
            'invoice_id.required'     => 'Kode Invoice tidak valid.',
            'invoice_id.exists'       => 'Data Invoice tidak ditemukan.',
            'bahan.array'             => 'Format data bahan tidak valid.',
            'bahan.*.id.required'     => 'ID bahan tidak ditemukan.',
            'bahan.*.id.exists'       => 'Data pemakaian bahan tidak ditemukan.',
            'bahan.*.jumlah.numeric'  => 'Jumlah pemakaian harus berupa angka (boleh desimal).',
            'bahan.*.jumlah.min'      => 'Jumlah pemakaian tidak boleh negatif.',
        ];
    }
}