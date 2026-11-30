<?php

namespace App\Exports;

use App\Models\SubscriptionPackage;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class SubscriptionPackagesExport implements FromCollection, WithHeadings, WithMapping, WithStyles, ShouldAutoSize
{
    private int $no = 0;

    public function collection(): Collection
    {
        return SubscriptionPackage::query()
            ->withCount([
                'subscriptionPackageBook as books_count',
                'subscriptionPackageUser as active_users_count' => function ($query): void {
                    $query->whereDate('expired_date', '>=', today());
                },
            ])
            ->get();
    }

    public function headings(): array
    {
        return [
            ['Data Paket Langganan dengan Buku dan Pengguna'],
            ['Nomor', 'Nama Paket Langganan', 'Harga', 'Jumlah Buku', 'Pelanggan Aktif'],
        ];
    }

    public function map($item): array
    {
        return [
            ++$this->no,
            $item->name_package,
            'Rp ' . number_format($item->price, 0, ',', '.'),
            $item->books_count,
            $item->active_users_count ?: 0,
        ];
    }

    public function styles(Worksheet $sheet): array
    {
        $sheet->mergeCells('A1:E1');

        $totalRows = $this->collection()->count() + 2;

        return [
            1 => [
                'font' => ['bold' => true, 'size' => 18],
                'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
            ],

            2 => [
                'font' => ['bold' => true],
                'fill' => [
                    'fillType' => Fill::FILL_SOLID,
                    'startColor' => ['rgb' => 'D9D9D9'],
                ],
            ],

            "A2:E{$totalRows}" => [
                'borders' => [
                    'allBorders' => [
                        'borderStyle' => Border::BORDER_THIN,
                        'color' => ['rgb' => '000000'],
                    ],
                ],
            ],
        ];
    }
}
