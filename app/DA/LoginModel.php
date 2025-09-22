<?php

namespace App\DA;

use Illuminate\Support\Facades\DB;

class LoginModel
{
    /**
     * Cari user berdasarkan token
     *
     * @param string $token
     * @return object|null
     */
    public static function login_by_token(string $token): ?object
    {
        // Ambil user dari tabel users berdasarkan api_token
        $user = DB::table('users')
            ->where('api_token', $token)
            ->first();

        return $user ?: null; // kalau ada return object user, kalau tidak return null
    }
}
