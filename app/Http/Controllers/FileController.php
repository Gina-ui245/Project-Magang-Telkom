<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class FileController extends Controller
{
    public function create()
    {
        return view('file.create');  
    }

    public function store(Request $request)
    {
        // Validasi upload
        $request->validate([
            'file' => 'required|image|mimes:jpg,jpeg,png,gif|max:2048',
        ]);

        try {
            $image = $request->file('file');
            $imageName = time() . '_' . $image->getClientOriginalName();

            // Pastikan folder public/images ada
            $path = public_path('images');
            if (!File::exists($path)) {
                File::makeDirectory($path, 0777, true, true);
            }

            $image->move($path, $imageName);

            return response()->json([
                'success' => true,
                'message' => 'File berhasil diupload',
                'file'    => $imageName,
                'url'     => asset('images/' . $imageName)
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal upload file: ' . $e->getMessage()
            ], 500);
        }
    }

    public function index()
    {
        $path = public_path('images');

        // Kalau folder tidak ada, buat array kosong
        if (!File::exists($path)) {
            $images = [];
        } else {
            $files = File::files($path);
            $images = [];

            foreach ($files as $file) {
                $images[] = [
                    'name' => $file->getFilename(),
                    'url'  => asset('images/' . $file->getFilename()),
                ];
            }
        }

        return view('file.index', compact('images'));
    }

    public function destroy($filename)
    {
        $path = public_path('images/' . $filename);

        if (File::exists($path)) {
            File::delete($path);
            return response()->json([
                'success' => true,
                'message' => 'File berhasil dihapus'
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'File tidak ditemukan'
        ], 404);
    }
}
