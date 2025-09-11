<?php
// File: database/seeders/UserSeeder.php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Baris ini aman, pastikan Anda sudah membuat model User
        if (class_exists(User::class)) {
            User::truncate();

            User::create([
                'name' => 'Administrator',
                'username' => 'admin',
                'password' => Hash::make('password'),
                'level' => 'admin',
            ]);

            User::create([
                'name' => 'Budi Karyawan',
                'username' => 'budi',
                'password' => Hash::make('password'),
                'level' => 'karyawan',
            ]);
        }
    }
}