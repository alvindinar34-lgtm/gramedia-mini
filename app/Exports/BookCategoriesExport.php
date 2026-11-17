<?php

namespace App\Exports;

use App\Models\BookCategories;
use App\Models\BookCategory;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class BookCategoriesExport implements FromCollection, WithHeadings, WithMapping, WithStyles
{
    public function collection(): Collection
    {
        return BookCategory::with('books')->get();
    }

    public function headings(): array
    {
        return [
            'No',
            'Nama Kategori', 
            'Jumlah Buku',
        ];
    }
    private $no = 0;
    public function map($item): array
    {
        return [
            ++$this->no,
            $item->name,
            $item->books ? $item->books->count() : 0,
        ];
    }
    

    public function styles(Worksheet $sheet): array
    {
        $totalRows = $this->collection()->count() + 1;

        return [
            // Header bold dan abu-abu
            1 => [
                'font' => [
                    'bold' => true,
                ],
                'fill' => [
                    'fillType' => Fill::FILL_SOLID,
                    'startColor' => [
                        'rgb' => 'D9D9D9',
                    ],
                ],
            ],

            // Border seluruh tabel
            'A1:C' . $totalRows => [
                'borders' => [
                    'allBorders' => [
                        'borderStyle' => Border::BORDER_THIN,
                        'color' => [
                            'argb' => '000000',
                        ],
                    ],
                ],
            ],
        ];
    }
}