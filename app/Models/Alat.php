<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Alat extends Model
{
    protected $table = 'alat';

    protected $fillable = [
        'nama_alat',
        'kategori',
        'stok',
        'satuan',
        'ukuran_id',
    ];

    protected $casts = [
        'stok' => 'integer',
    ];

    // ===== RELASI =====
    public function ukuran()
    {
        return $this->belongsTo(Ukuran::class, 'ukuran_id');
    }

    /**
     * ⬅️ TAMBAHAN: Relasi ke tabel peminjaman.
     * Wajib ada agar AlatController bisa mengecek riwayat sebelum menghapus.
     */
    public function peminjamanAlat()
    {
        return $this->hasMany(Peminjaman::class, 'alat_id');
    }
}