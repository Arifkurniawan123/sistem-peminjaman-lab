<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Border;

class LaporanAlatExport implements FromArray, WithHeadings, WithStyles, WithColumnWidths
{
    public function __construct(
        private array $data,
        private string $praktikumNama,
        private string $periode,
        private string $namaAdmin
    ) {}

    public function headings(): array
    {
        return [
            ['LAPORAN PEMINJAMAN ALAT'],
            ['Praktikum: ' . $this->praktikumNama],
            ['Periode: ' . $this->periode],
            [],
            // ⬅️ Peminjam pindah ke urutan ke-2
            ['No', 'Peminjam', 'Nama Alat', 'Kategori', 'Ukuran', 'Satuan', 'Total Dipinjam', 'Kondisi Terakhir'],
        ];
    }

    public function array(): array
    {
        $out = [];
        foreach ($this->data as $i => $item) {
            $out[] = [
                $i + 1,
                $item['peminjam'], // ⬅️ Peminjam ke-2
                $item['nama_alat'],
                $item['kategori'],
                $item['ukuran'],
                $item['satuan'],
                $item['jumlah'],
                ucfirst($item['kondisi']),
            ];
        }

        $out[] = [];
        $out[] = [];
        $out[] = ['', '', '', '', '', '', '', 'Admin Laboratorium,'];
        $out[] = []; // Spasi untuk tanda tangan manual (jika dicetak)
        $out[] = [];
        $out[] = ['', '', '', '', '', '', '', $this->namaAdmin];

        return $out;
    }

    public function columnWidths(): array
    {
        return [
            'A' => 5, 'B' => 25, 'C' => 30, 'D' => 20, 'E' => 15, 'F' => 15, 'G' => 18, 'H' => 22,
        ];
    }

    public function styles(Worksheet $sheet): array
    {
        $lastDataRow = count($this->data) + 5;
        $ttdRow = count($this->data) + 9;

        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(14);
        $sheet->getStyle('A2')->getFont()->setBold(true);
        $sheet->getStyle('A3')->getFont()->setBold(true);

        $sheet->getStyle('A5:H5')->getFont()->setBold(true);
        $sheet->getStyle('A5:H5')->getFill()
            ->setFillType(Fill::FILL_SOLID)
            ->getStartColor()->setARGB('FFE0E0E0');

        $sheet->getStyle("A5:H{$lastDataRow}")
            ->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);

        // Rata tengah untuk kolom H (Tanda Tangan)
        $sheet->getStyle('H' . ($ttdRow - 1))->getAlignment()->setHorizontal('center');
        $sheet->getStyle('H' . ($ttdRow + 2))->getAlignment()->setHorizontal('center');

        return [];
    }
}