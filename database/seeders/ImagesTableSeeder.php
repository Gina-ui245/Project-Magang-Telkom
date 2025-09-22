<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ImagesTableSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('images')->insert([
            [
                'nama'       => 'Contoh Gambar 1',
                'path'       => 'images/sample1.jpg',
                'gambar'     => 'sample1.jpg',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama'       => 'Contoh Gambar 2',
                'path'       => 'images/sample2.jpg',
                'gambar'     => 'sample2.jpg',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
