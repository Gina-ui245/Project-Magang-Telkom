<?php

namespace App\Http\Controllers;

use App\Models\Image;
use App\Exports\ImagesExport;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class ImageController extends Controller
{
    // Tampilkan semua gambar
    public function index()
    {
        $images = Image::all();
        return view('images.index', compact('images'));
    }

    // Form upload gambar
    public function create()
    {
        return view('images.create');
    }

    // Simpan gambar baru
    public function store(Request $request)
    {
        $request->validate([
            'name'  => 'required|string|max:255',
            'image' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('images', 'public');

            Image::create([
                'name' => $request->name,
                'path' => $path,
            ]);

            return redirect()->route('images.index')->with('success', 'Image uploaded successfully.');
        }

        return back()->withErrors(['image' => 'Failed to upload image.']);
    }

    // Export gambar ke Excel
    public function export()
    {
        return Excel::download(new ImagesExport, 'images.xlsx');
    }

    // Hapus gambar
    public function destroy(Image $image)
    {
        // Hapus file fisik jika ada
        if (file_exists(storage_path('app/public/' . $image->path))) {
            unlink(storage_path('app/public/' . $image->path));
        }

        $image->delete();

        return redirect()->route('images.index')->with('success', 'Image deleted successfully.');
    }
}
