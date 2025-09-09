<?php

namespace App\DA;

class LoginModel
{
    public static function login_by_token($token)
    {
        // Sementara pakai dummy data untuk testing
        // Silakan ubah logika ini agar sesuai dengan kebutuhan (misalnya query ke database)

        if ($token === 'valid_token_123') {
            return json_encode([
                'data' => [
                    'nik' => '1234567890',
                    'nama' => 'Test User'
                ]
            ]);
        }

        // Jika token tidak valid
        return null;
    }
}
