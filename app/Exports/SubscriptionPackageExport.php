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
    return SubscriptionPackage::withCount([
        'subscriptionPackageBook as books_count',
        'subscriptionPackage as active_users_count' => function ($query): void {
            $query->whereDate('expired_date', '>=', today());
        },
    ])->get();
}
    public function headings(): array
    {
        return [
            // baris 1: judul
            ['Data Paket Langganan dengan Buku dan Pengguna'],
            // baris 2: header kolom
            ['Nomor', 'Nama Paket Langganan', 'Harga', 'Jumlah Buku', 'Pelanggan Aktif'],
        ];
    }

    public function map($item): array
    {
        return [
            ++$this->no,
            $item->nama_package,
            'Rp ' . number_format($item->price, 0, ',', '.'),
            $item->books_count,
            $item->active_users_count ?: '',
        ];
    }

    public function styles(Worksheet $sheet): array
    {
        // gabungkan sel judul A1 sampai E1
        $sheet->mergeCells('A1:E1');

        // 1 baris judul + 1 baris header + jumlah data
        $totalRows = $this->collection()->count() + 2;

        return [
            // judul: tebal, ukuran seperti h2, rata tengah
            1 => [
                'font' => ['bold' => true, 'size' => 18],
                'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
            ],

            // header: tebal + abu-abu
            2 => [
                'font' => ['bold' => true],
                'fill' => [
                    'fillType'   => Fill::FILL_SOLID,
                    'startColor' => ['rgb' => 'D9D9D9'],
                ],
            ],

            // border tabel (header + data)
            "A2:E{$totalRows}" => [
                'borders' => [
                    'allBorders' => [
                        'borderStyle' => Border::BORDER_THIN,
                        'color'       => ['rgb' => '000000'],
                    ],
                ],
            ],
        ];
    }
}