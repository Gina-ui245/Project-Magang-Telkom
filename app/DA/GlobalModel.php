<?php

namespace App\DA;

class GlobalModel
{
    public static function getById($table, $conditions): ?array
    {
        if (!empty($conditions) && isset($conditions[0][1])) {
            return [
                'id'       => 1,
                'name'     => 'User Name',
                'nik_user' => $conditions[0][1],
            ];
        }

        // Jika tidak ada kondisi
        return null;
    }
}
