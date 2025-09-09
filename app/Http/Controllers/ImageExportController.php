<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Exports\ImagesExport;
use Maatwebsite\Excel\Facades\Excel;

class ImageExportController extends Controller
{
    /**
     * Export data images (bisa JSON atau Excel)
     */
    public function export(Request $request)
    {
        $type = $request->query('type', 'json'); // default JSON

        if ($type === 'excel') {
            return Excel::download(new ImagesExport, 'images.xlsx');
        }

        // Default: JSON
        $images = DB::table('images')
            ->select('id', 'nama', 'path', 'gambar', 'created_at')
            ->get();

        return response()->json([
            'status' => 'success',
            'data'   => $images
        ]);
    }
}
