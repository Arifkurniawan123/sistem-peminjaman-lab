<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class TemplateAlatExport implements FromArray, WithHeadings, WithStyles
{
    public function headings(): array
    {
        // Menambahkan kolom Kategori
        return ['Nama Alat', 'Kategori', 'Ukuran', 'Satuan', 'Stok'];
    }

    public function array(): array
    {
        return [
            ['Labu Ukur',    'Alat Gelas', '5 mL',   'pcs', 105],
            ['Labu Ukur',    'Alat Gelas', '10 mL',  'pcs', 210],
            ['Beaker Glass', 'Alat Gelas', '100 mL', 'pcs', 239],
            ['Neraca',       '',           '',       'unit', ], // Contoh kategori & ukuran kosong
        ];
    }

    public function styles(Worksheet $sheet): null
    {
        // Menebalkan semua header (kolom A sampai E)
        $sheet->getStyle('A1:E1')->getFont()->setBold(true);
        return null;
    }
}