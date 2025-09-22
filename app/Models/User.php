<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $table = 'users';

    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Override supaya Laravel Auth pakai password plain text
     */
    public function getAuthPassword()
    {
        return $this->password;
    }

    // Relasi: 1 User bisa punya banyak Image
    public function images()
    {
        return $this->hasMany(Image::class, 'user_id');
    }
}
