<?php

namespace App\Exports;

use App\Models\Book;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class BooksExport implements FromCollection, ShouldAutoSize, WithHeadings, WithMapping
{
    private int $number = 0;

    public function collection(): Collection
    {
        return Book::with('bookCategory')->get();
    }

    public function headings(): array
    {
        return [
            'No',
            'Judul',
            'Penulis',
            'Penerbit',
            'Kategori',
            'Harga',
            'Tanggal Terbit',
            'Jumlah Halaman',
            'Bahasa',
            'Deskripsi',
        ];
    }

    public function map($book): array
    {
        return [
            ++$this->number,
            $book->title,
            $book->writer,
            $book->publisher,
            $book->bookCategory?->name,
            $book->price,
            $book->release_date,
            $book->page_of_book,
            $book->language,
            $book->description,
        ];
    }
}
