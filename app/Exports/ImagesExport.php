<?php

namespace App\Exports;

use App\Models\Image;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;

class ImagesExport implements FromCollection, WithHeadings, WithEvents
{
    public function collection()
    {
        return Image::select('id', 'name', 'path')->get();
    }

    public function headings(): array
    {
        return ['ID', 'Nama Gambar', 'Preview Path'];
    }

    // Optional: menambahkan styling / image preview di Excel
    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function(AfterSheet $event) {
                // Auto size kolom
                foreach(range('A','C') as $col) {
                    $event->sheet->getDelegate()->getColumnDimension($col)->setAutoSize(true);
                }
            },
        ];
    }
}
