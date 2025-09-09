<?php

namespace App\Exports;

use App\Models\User;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class UsersExport implements FromCollection, WithHeadings
{
    /**
     * Ambil data user untuk diexport
     */
    public function collection()
    {
        return User::select('id', 'name', 'email')->get();
    }

    /**
     * Heading kolom di Excel
     */
    public function headings(): array
    {
        return [
            'ID',
            'Nama',
            'Email',
        ];
    }
}
