<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Image extends Model
{
    // Nama tabel (opsional, default: 'images')
    protected $table = 'images';

    // Kolom yang bisa diisi massal
    protected $fillable = [
        'name', // atau 'nama' sesuai field DB
        'path'
    ];

    // Aktifkan timestamps (default true)
    public $timestamps = true;

     // Relasi: gambar milik user
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
