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
        $image = $request->file('file');
        $imageName = time() . '_' . $image->getClientOriginalName();
        $image->move(public_path('images'), $imageName);

        return response()->json(['success' => $imageName]);
    }

    public function index()
    {
        // Ambil semua file di folder public/images
        $files = File::files(public_path('images'));

        // Buat array berisi nama file
        $images = [];
        foreach ($files as $file) {
            $images[] = [
                'name' => $file->getFilename(),
                'url'  => asset('images/' . $file->getFilename()),
            ];
        }

        return view('file.index', compact('images'));
    }
}
