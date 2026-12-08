<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Bahan extends Model
{
    protected $table = 'bahan';

    protected $fillable = [
        'nama_bahan',
        'merk',
        'stok',
        'stok_botol',
        'isi_per_botol',
        'satuan',
    ];

    protected $casts = [
        'stok'          => 'decimal:10',
        'stok_botol'    => 'integer',
        'isi_per_botol' => 'decimal:10',
    ];

    // ===== RELASI =====

    /**
     * Relasi ke tabel pemakaian bahan.
     * Dipakai untuk mencegah penghapusan bahan jika sudah ada riwayat pemakaian.
     */
    public function pemakaianBahan()
    {
        return $this->hasMany(Pemakaian::class, 'bahan_id');
    }

    // ===== ACCESSOR =====
    public function getTotalStokAttribute(): float
    {
        return ($this->stok_botol * $this->isi_per_botol) + $this->stok;
    }

    public function getStokLabelAttribute(): string
    {
        $parts = [];

        if ($this->stok_botol > 0) {
            $parts[] = $this->stok_botol . ' botol';
        }

        if ($this->stok > 0) {
            $parts[] = $this->stok . ' ' . $this->satuan;
        }

        return $parts ? implode(' + ', $parts) : '0 ' . $this->satuan;
    }

    // ===== LOGIKA STOK =====

    /** Jumlah angka di belakang koma yang dipakai untuk semua hitungan stok. */
    private const PRESISI = 4;

    /**
     * Ambil stok untuk pemakaian: Potong dari Isi Botol dulu, baru Sisa (Loose).
     * Return [jumlah_loose, jumlah_botol] yang terpakai.
     *
     * @throws \DomainException kalau stok tidak cukup
     */
    public function ambilStok(float|string $jumlah): array
    {
        $jumlah = round((float) $jumlah, self::PRESISI);

        if ($jumlah <= 0) {
            return [0, 0];
        }

        $stokBotol = (int) $this->stok_botol;
        $isi       = (float) $this->isi_per_botol;
        $stokLoose = (float) $this->stok;

        $sisaAmbil     = $jumlah;
        $botolTerpakai = 0;
        $looseTerpakai = 0.0;
        $sisaBotolBaru = 0.0;

        // 1. Potong dari Isi Botol dulu (jika ada botol)
        if ($stokBotol > 0 && $isi > 0) {
            $kapasitasBotol = round($stokBotol * $isi, self::PRESISI);

            if ($sisaAmbil >= $kapasitasBotol) {
                // Habiskan semua botol -> botol jadi 0, sisanya lanjut ke loose
                $botolTerpakai = $stokBotol;
                $sisaAmbil     = round($sisaAmbil - $kapasitasBotol, self::PRESISI);
            } else {
                // Ambil sebagian: buka botol secukupnya, sisa isi botol yang dibuka masuk ke loose.
                // round() dulu supaya 1.1 / 0.1 = 11.000000000000002 tidak dihitung 12 botol.
                $botolTerpakai = (int) ceil(round($sisaAmbil / $isi, 6));
                $sisaBotolBaru = round(($botolTerpakai * $isi) - $sisaAmbil, self::PRESISI);
                $sisaAmbil     = 0.0;
            }
        }

        // 2. Kalau masih kurang (botol sudah habis), potong dari Sisa (Loose)
        if ($sisaAmbil > 0) {
            $looseTerpakai = min($sisaAmbil, $stokLoose);
            $sisaAmbil     = round($sisaAmbil - $looseTerpakai, self::PRESISI);
        }

        // 3. Validasi jika stok benar-benar tidak cukup
        if ($sisaAmbil > 0) {
            throw new \DomainException(
                "Stok {$this->nama_bahan} tidak cukup untuk " . floatval($jumlah) . " {$this->satuan}."
            );
        }

        // 4. Update Database
        $botolBaru = $stokBotol - $botolTerpakai;

        $this->update([
            'stok_botol'    => $botolBaru,
            'stok'          => round($stokLoose - $looseTerpakai + $sisaBotolBaru, self::PRESISI),
            'isi_per_botol' => $botolBaru === 0 ? 0 : $isi,
        ]);

        return [$looseTerpakai, $botolTerpakai];
    }

    /** Kembalikan stok (koreksi pemakaian turun) ke loose. */
    public function kembalikanStok(float|string $jumlah): void
    {
        $jumlah = round((float) $jumlah, self::PRESISI);

        if ($jumlah > 0) {
            $this->update([
                'stok' => round((float) $this->stok + $jumlah, self::PRESISI),
            ]);
        }
    }
}