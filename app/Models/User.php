<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'user_name',
        'password',
        'role',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
        ];
    }

    /**
     * PENTING: Method ini memastikan Laravel menggunakan 'id' sebagai identifier
     * bukan 'user_name', sehingga session akan menyimpan ID (bigint)
     */
    public function getAuthIdentifierName()
    {
        return 'id';
    }

    /**
     * Return ID untuk session storage
     */
    public function getAuthIdentifier()
    {
        return $this->id;
    }
}