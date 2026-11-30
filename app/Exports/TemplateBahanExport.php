<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithColumnFormatting; // ⬅️ Tambahkan ini
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat; // ⬅️ Tambahkan ini

class TemplateBahanExport implements FromArray, WithHeadings, WithStyles, WithColumnFormatting
{
    public function headings(): array
    {
        return [
            'Nama Bahan', 
            'Merk', 
            'Satuan', 
            'Sisa Loose', 
            'Jumlah Botol', 
            'Isi per Botol', 
            'Total Stok'
        ];
    }

    public function array(): array
    {
        return [
            ['Braird-Parker Agar', 'Oxoid',  'g',  12.8, 1,  12.89, 25.69],
            ['Etanol',             'Merck',  'mL', 0,    null, null, 0],
            ['Natrium Klorida',    '',       'g',  0,    null, null, 0], 
        ];
    }

    public function styles(Worksheet $sheet): null
    {
        $sheet->getStyle('A1:G1')->getFont()->setBold(true);
        return null;
    }

    // ⬅️ TAMBAHKAN METHOD INI UNTUK FORMAT ANGKA
    public function columnFormats(): array
    {
        return [
            // General: angka tampil apa adanya (0.125 tetap 0.125, bukan dibulatkan jadi 0.13)
            'D' => NumberFormat::FORMAT_GENERAL, // Sisa Loose
            'E' => NumberFormat::FORMAT_NUMBER,  // Jumlah Botol (bilangan bulat)
            'F' => NumberFormat::FORMAT_GENERAL, // Isi per Botol
            'G' => NumberFormat::FORMAT_GENERAL, // Total Stok
        ];
    }
}