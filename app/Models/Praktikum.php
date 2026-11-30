<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Praktikum extends Model
{
    // Nama tabel di database
    protected $table = 'praktikum';

    // Kolom yang boleh diisi massal
    protected $fillable = [
        'nama',
        'keterangan'
    ];

    // ===== RELASI =====
    // 1 praktikum bisa punya banyak peminjaman alat
    public function peminjamanAlat()
    {
        return $this->hasMany(Peminjaman::class, 'praktikum_id');
    }

    // 1 praktikum bisa punya banyak pemakaian bahan
    public function pemakaianBahan()
    {
        return $this->hasMany(Pemakaian::class, 'praktikum_id');
    }

    // ===== SCOPE =====
    // Praktikum::cari('farmakognosi')->get()
    public function scopeCari($query, $keyword)
    {
        return $query->where(function ($q) use ($keyword) {
            $q->where('nama', 'like', "%{$keyword}%")
              ->orWhere('keterangan', 'like', "%{$keyword}%");
        });
    }
}