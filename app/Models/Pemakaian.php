<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;  

class Pemakaian extends Model
{
    use SoftDeletes; 
    protected $table = 'pemakaian_bahan';

    protected $fillable = [
        'invoice_id',
        'peminjam_id',
        'bahan_id',
        'praktikum_id',
        'tanggal_pakai',
        'jumlah',
        'jumlah_botol',
        'jumlah_loose',
        'status',
        'keterangan',
        'jumlah_usulan',
        'status_perubahan' 
    ];

    protected $casts = [
        'tanggal_pakai' => 'date',
        'jumlah'        => 'decimal:10', 
        'jumlah_botol'  => 'decimal:10', 
        'jumlah_loose'  => 'decimal:10', 
        'jumlah_usulan' => 'decimal:10', 
    ];

    // ===== RELASI =====
    public function peminjam()
    {
        return $this->belongsTo(Peminjam::class, 'peminjam_id');
    }

    public function bahan()
    {
        return $this->belongsTo(Bahan::class, 'bahan_id');
    }

    public function praktikum()
    {
        return $this->belongsTo(Praktikum::class, 'praktikum_id');
    }

    // ===== SCOPE =====
    public function scopeMenunggu($query)
    {
        return $query->where('status', 'menunggu');
    }

    public function scopeDiserahkan($query)
    {
        return $query->where('status', 'diserahkan');
    }

    public function scopeDitolak($query)
    {
        return $query->where('status', 'ditolak');
    }

    public function scopeSelesai($query)
    {
        return $query->whereIn('status', ['diserahkan', 'ditolak']);
    }

    // ===== HELPER =====
    public function isMenunggu(): bool
    {
        return $this->status === 'menunggu';
    }

    public function isDiserahkan(): bool
    {
        return $this->status === 'diserahkan';
    }

    public function isDitolak(): bool
    {
        return $this->status === 'ditolak';
    }

    // ===== ACCESSOR =====
    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'menunggu'   => 'Menunggu Verifikasi',
            'diserahkan' => 'Sudah Diserahkan',
            'ditolak'    => 'Ditolak',
            default      => '-',
        };
    }

    public function getStatusColorAttribute(): string
    {
        return match ($this->status) {
            'menunggu'   => 'yellow',
            'diserahkan' => 'green',
            'ditolak'    => 'red',
            default      => 'zinc',
        };
    }

    // ===== TOTAL BIAYA =====
    public function getTotalBiayaAttribute(): float
    {
        return ($this->bahan->biaya ?? 0) * $this->jumlah;
    }

    public function getDetailPemakaianAttribute(): string
    {
        $botol = $this->jumlah_botol;
        $loose = $this->jumlah_loose;
        $satuan = $this->bahan->satuan ?? '';

        if ($botol > 0 && $loose > 0) {
            return "{$botol} botol + {$loose} {$satuan}";
        }

        if ($botol > 0) {
            return "{$botol}botol";
        }

        if ($loose > 0) {
            return "{$loose}{$satuan}";
        }

        return "{$this->jumlah}{$satuan}";
    }

    public function getTotalAttribute(): string
    {
        return $this->jumlah . '' . ($this->bahan->satuan ?? '');
    }

    public function invoice()
    {
        return $this->belongsTo(Invoice::class, 'invoice_id');
    }
}
