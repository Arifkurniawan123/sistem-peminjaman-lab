<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;

class ErrorReportExport implements FromArray, WithHeadings
{
    public function __construct(private array $errors) {}

    public function headings(): array
    {
        return ['no', 'pesan_error'];
    }

    public function array(): array
    {
        $out = [];
        foreach ($this->errors as $i => $msg) {
            $out[] = [$i + 1, $msg];
        }
        return $out;
    }
}