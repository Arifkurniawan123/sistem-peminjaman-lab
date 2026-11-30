<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Border;

class LaporanBahanExport implements FromArray, WithHeadings, WithStyles, WithColumnWidths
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
            ['LAPORAN PEMAKAIAN BAHAN'],
            ['Praktikum: ' . $this->praktikumNama],
            ['Periode: ' . $this->periode],
            [],
            // ⬅️ Peminjam pindah ke urutan ke-2
            ['No', 'Peminjam', 'Nama Bahan', 'Merk', 'Satuan', 'Total Pakai'],
        ];
    }

    public function array(): array
    {
        $out = [];
        foreach ($this->data as $i => $item) {
            $out[] = [
                $i + 1,
                $item['peminjam'],
                $item['nama_bahan'],
                $item['merk'],
                $item['satuan'],
                floatval($item['jumlah']), // ⬅️ Tambahkan floatval di sini
            ];
        }

        $out[] = [];
        $out[] = [];
        $out[] = ['', '', '', '', '', 'Admin Laboratorium,'];
        $out[] = []; // Spasi untuk tanda tangan manual
        $out[] = [];
        $out[] = ['', '', '', '', '', $this->namaAdmin];

        return $out;
    }

    public function columnWidths(): array
    {
        return [
            'A' => 5, 'B' => 25, 'C' => 30, 'D' => 20, 'E' => 15, 'F' => 18,
        ];
    }

    public function styles(Worksheet $sheet): array
    {
        $lastDataRow = count($this->data) + 5;
        $ttdRow = count($this->data) + 9;

        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(14);
        $sheet->getStyle('A2')->getFont()->setBold(true);
        $sheet->getStyle('A3')->getFont()->setBold(true);

        $sheet->getStyle('A5:F5')->getFont()->setBold(true);
        $sheet->getStyle('A5:F5')->getFill()
            ->setFillType(Fill::FILL_SOLID)
            ->getStartColor()->setARGB('FFE0E0E0');

        $sheet->getStyle("A5:F{$lastDataRow}")
            ->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);

        // Rata tengah untuk kolom F (Tanda Tangan)
        $sheet->getStyle('F' . ($ttdRow - 1))->getAlignment()->setHorizontal('center');
        $sheet->getStyle('F' . ($ttdRow + 2))->getAlignment()->setHorizontal('center');

        return [];
    }
}