<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Image;
use App\Exports\ImagesExport;
use Maatwebsite\Excel\Facades\Excel;

class ImageExportController extends Controller
{
    /**
     * Export data images (JSON atau Excel)
     */
    public function export(Request $request)
    {
        $type = $request->query('type', 'json'); // default JSON

        if ($type === 'excel') {
            return Excel::download(new ImagesExport, 'images.xlsx');
        }

        // Default: JSON
        $images = Image::select('id', 'name', 'path', 'created_at')->get();

        return response()->json([
            'status' => 'success',
            'data'   => $images
        ]);
    }
}
