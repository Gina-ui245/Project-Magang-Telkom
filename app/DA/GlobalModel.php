<?php

namespace App\DA;

class GlobalModel {
    public static function getById($table, $conditions) {
        // Contoh dummy return
        return [
            'id' => 1,
            'name' => 'User Name',
            'nik_user' => $conditions[0][1]
        ];
    }
}