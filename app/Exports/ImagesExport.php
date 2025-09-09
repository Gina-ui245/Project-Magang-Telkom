<?php

namespace App\Exports;

use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithDrawings;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;

class ImagesExport implements FromCollection, WithHeadings, WithDrawings
{
    private $images;

    public function __construct()
    {
        // Ambil semua data dari tabel images
        $this->images = DB::table('images')->get();
    }

    /**
     * Data untuk kolom Excel
     */
    public function collection()
    {
        return $this->images->map(function ($img) {
            return [
                $img->id,
                $img->name ?? $img->nama, // antisipasi kalau pakai 'name' atau 'nama'
                $img->path,
            ];
        });
    }

    /**
     * Heading kolom Excel
     */
    public function headings(): array
    {
        return [
            'ID',
            'Nama Gambar',
            'Path',
        ];
    }

    /**
     * Tambahkan gambar ke Excel
     */
    public function drawings()
    {
        $drawings = [];

        foreach ($this->images as $index => $img) {
            // Lokasi file asli di storage
            $path = storage_path('app/public/' . $img->path);

            if (file_exists($path)) {
                $drawing = new Drawing();
                $drawing->setName($img->name ?? $img->nama);
                $drawing->setDescription('Gambar ' . ($img->name ?? $img->nama));
                $drawing->setPath($path);
                $drawing->setHeight(80);
                $drawing->setCoordinates('D' . ($index + 2)); // Mulai baris 2 (karena baris 1 headings)

                $drawings[] = $drawing;
            }
        }

        return $drawings;
    }
}
