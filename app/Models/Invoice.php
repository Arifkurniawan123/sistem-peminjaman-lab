<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
    protected $table = 'invoice';

    protected $fillable = [
        'kode_invoice',
        'peminjam_id',
        'praktikum_id',
        'status',
        'keterangan',
    ];

    // Relasi
    public function peminjam()
    {
        return $this->belongsTo(Peminjam::class, 'peminjam_id');
    }

    public function praktikum()
    {
        return $this->belongsTo(Praktikum::class, 'praktikum_id');
    }

    public function peminjamanAlat()
    {
        return $this->hasMany(Peminjaman::class, 'invoice_id');
    }

    public function pemakaianBahan()
    {
        return $this->hasMany(Pemakaian::class, 'invoice_id');
    }

    // Helper
    public function isMenunggu(): bool    { return $this->status === 'menunggu'; }
    public function isDiserahkan(): bool  { return $this->status === 'diserahkan'; }
    public function isSelesai(): bool     { return $this->status === 'selesai'; }
    public function isDitolak(): bool     { return $this->status === 'ditolak'; }

    /**
     * Sinkronkan status invoice berdasarkan status alat & bahan di dalamnya.
     * menunggu   : masih ada alat/bahan yang menunggu
     * diserahkan : ada alat dipinjam/sebagian atau bahan diserahkan
     * selesai    : ada item sukses & tidak ada yang menunggu/aktif
     * ditolak    : SEMUA item ditolak
     */
    public function sinkronStatus(): void
    {
        // 1. Kalau masih ada yang menunggu → invoice menunggu
        $menunggu = $this->peminjamanAlat()->where('status', 'menunggu')->exists()
            || $this->pemakaianBahan()->where('status', 'menunggu')->exists();

        if ($menunggu) {
            $this->update(['status' => 'menunggu']);
            return;
        }

        // 2. Kalau sudah 'selesai' (final oleh user), jangan override
        if ($this->status === 'selesai') {
            return;
        }

        // 3. Ada yang masih aktif → diserahkan
        $aktif = $this->peminjamanAlat()->whereIn('status', ['dipinjam', 'sebagian'])->exists()
            || $this->pemakaianBahan()->where('status', 'diserahkan')->exists();

        if ($aktif) {
            $this->update(['status' => 'diserahkan']);
            return;
        }

        // 4. Semua item final (dikembalikan / ditolak)
        //    Kalau semua ditolak → 'ditolak', kalau ada sukses → 'selesai'
        $total   = $this->peminjamanAlat()->count() + $this->pemakaianBahan()->count();
        $ditolak = $this->peminjamanAlat()->where('status', 'ditolak')->count()
            + $this->pemakaianBahan()->where('status', 'ditolak')->count();

        $this->update([
            'status' => ($total > 0 && $ditolak === $total) ? 'ditolak' : 'selesai',
        ]);
    }
}