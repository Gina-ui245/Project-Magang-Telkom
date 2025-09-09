<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;

class EditExcelExport implements WithEvents
{
    use Exportable;

    public function registerEvents(): array
    {  
        return [
            AfterSheet::class => function (AfterSheet $event) {

                // === SISIPKAN GAMBAR DI KOLOM C2 ===
                $drawing = new Drawing();
                $drawing->setName('Sample Image');
                $drawing->setDescription('Inserted Image');
                $drawing->setPath(public_path('images/sample.png')); // Lokasi gambar
                $drawing->setHeight(80); // tinggi gambar
                $drawing->setCoordinates('C2'); // posisi gambar di Excel
                $drawing->setWorksheet($event->sheet->getDelegate());

                // === EDIT TEKS DI KOLOM A1 ===
                $event->sheet->setCellValue('A1', 'Judul Baru');

                // === GANTI ISI KOLOM B5 ===
                $event->sheet->setCellValue('B5', 'Data yang diubah');
            }
        ];
    }
}
