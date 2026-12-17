<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Peminjam extends Model
{

   
    protected $table = 'peminjam';

    protected $fillable = [
        'nama',
        'identitas',
        'tipe',
        'prodi_instansi',
        'no_hp',
        'praktikum_id',
    ];

    // ===== RELASI =====

    public function praktikum()
    {
        return $this->belongsTo(Praktikum::class, 'praktikum_id');
    }

    /**
     * Invoice terakhir (abaikan yang ditolak).
     * Dipakai untuk tahu "praktikum terakhir" peminjam.
     */
    public function invoiceTerakhir()
    {
        return $this->hasOne(Invoice::class, 'peminjam_id')
            ->where('status', '!=', 'ditolak')
            ->latestOfMany();
    }

    public function peminjamanAlat()
    {
        return $this->hasMany(Peminjaman::class, 'peminjam_id');
    }

    public function pemakaianBahan()
    {
        return $this->hasMany(Pemakaian::class, 'peminjam_id');
    }

    // ===== SCOPE =====

    public function scopeMahasiswa($query)
    {
        return $query->where('tipe', 'mahasiswa');
    }

    public function scopeDosen($query)
    {
        return $query->where('tipe', 'dosen');
    }

    public function scopePeneliti($query)
    {
        return $query->where('tipe', 'peneliti');
    }

    public function scopeCari($query, $keyword)
    {
        return $query->where('nama', 'like', "%{$keyword}%");
    }

    // ===== HELPER =====

    public function isMahasiswa(): bool
    {
        return $this->tipe === 'mahasiswa';
    }

    public function isDosen(): bool
    {
        return $this->tipe === 'dosen';
    }

    public function isPeneliti(): bool
    {
        return $this->tipe === 'peneliti';
    }

    // ===== ACCESSOR =====

    public function getTipeLabelAttribute(): string
    {
        return match ($this->tipe) {
            'mahasiswa' => 'Mahasiswa',
            'dosen'     => 'Dosen',
            'peneliti'  => 'Peneliti',
            default     => '-',
        };
    }

    public function getTipeColorAttribute(): string
    {
        return match ($this->tipe) {
            'mahasiswa' => 'blue',
            'dosen'     => 'purple',
            'peneliti'  => 'orange',
            default     => 'zinc',
        };
    }

    public function getPraktikumTerakhirNamaAttribute(): ?string
    {
        return $this->praktikum?->nama
            ?? $this->invoiceTerakhir?->praktikum?->nama;
    }
}