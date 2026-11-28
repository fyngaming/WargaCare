<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class WargaTemplateExport implements FromCollection, ShouldAutoSize, WithHeadings, WithStyles
{
    /**
     * Data contoh untuk template Excel.
     */
    public function collection(): Collection
    {
        return collect([
            [
                'nama' => 'Bpk. Ahmad Fauzi',
                'no_hp' => '081298765432',
                'blok_rumah' => 'Blok D1 No. 04',
                'lebar_rumah' => 7.5,
                'jumlah_anggota_keluarga' => 4,
            ],
            [
                'nama' => 'Ibu Ratna Dewi',
                'no_hp' => '081234567899',
                'blok_rumah' => 'Blok D1 No. 05',
                'lebar_rumah' => 6.0,
                'jumlah_anggota_keluarga' => 3,
            ],
        ]);
    }

    /**
     * Header kolom Excel.
     */
    public function headings(): array
    {
        return [
            'nama',
            'no_hp',
            'blok_rumah',
            'lebar_rumah',
            'jumlah_anggota_keluarga',
        ];
    }

    /**
     * Styling baris header.
     */
    public function styles(Worksheet $sheet): array
    {
        return [
            1 => [
                'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
                'fill' => [
                    'fillType' => Fill::FILL_SOLID,
                    'startColor' => ['rgb' => '1E3A8A'], // Deep Blue
                ],
            ],
        ];
    }
}
