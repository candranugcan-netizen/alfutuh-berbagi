<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class EventQuizTemplateExport implements FromArray, WithHeadings, ShouldAutoSize, WithStyles
{
    public function headings(): array
    {
        return [
            'pertanyaan',
            'pilihan_a',
            'pilihan_b',
            'pilihan_c',
            'pilihan_d',
            'pilihan_e_opsional',
            'jawaban_benar',
        ];
    }

    public function array(): array
    {
        return [
            [
                'Siapakah sahabat yang mendapat julukan Ash-Shiddiq?',
                'Umar bin Khattab',
                'Abu Bakar',
                'Utsman bin Affan',
                'Ali bin Abi Thalib',
                '',
                'B',
            ],
            [
                'Berapa jumlah rukun Islam?',
                '3',
                '4',
                '5',
                '6',
                '7',
                'C',
            ],
        ];
    }

    public function styles(Worksheet $sheet): array
    {
        return [
            1 => ['font' => ['bold' => true, 'color' => ['rgb' => '155E4B']]],
        ];
    }
}
