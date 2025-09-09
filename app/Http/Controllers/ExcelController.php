<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;

class ExcelController extends Controller
{
    /**
     * Edit template Excel, ganti data & sisipkan gambar
     */
    public function editTemplate()
    {
        // === 1. Load Template Excel ===
        $templatePath = storage_path('app/template.xlsx');
        if (!file_exists($templatePath)) {
            return response()->json([
                'status' => 'error',
                'message' => "Template Excel tidak ditemukan di: {$templatePath}"
            ], 404);
        }

        $spreadsheet = IOFactory::load($templatePath);
        $sheet = $spreadsheet->getActiveSheet();

        // === 2. Ganti data di sel tertentu ===
        $sheet->setCellValue('B2', 'Data Baru dari Laravel');
        $sheet->setCellValue('B3', 'Tanggal: ' . now()->format('d-m-Y'));

        // === 3. Sisipkan gambar di kolom tertentu ===
        $imagePath = public_path('images/sample.png');
        if (file_exists($imagePath)) {
            $drawing = new Drawing();
            $drawing->setName('Sample Image');
            $drawing->setDescription('Gambar Sample');
            $drawing->setPath($imagePath);
            $drawing->setCoordinates('C3');
            $drawing->setHeight(80);
            $drawing->setWorksheet($sheet);
        }

        // === 4. Simpan hasil sementara di storage ===
        $hasilPath = storage_path('app/hasil.xlsx');
        $writer = IOFactory::createWriter($spreadsheet, 'Xlsx');
        $writer->save($hasilPath);

        // === 5. Download hasilnya & hapus file sementara ===
        return response()->download($hasilPath)->deleteFileAfterSend(true);
    }
}
