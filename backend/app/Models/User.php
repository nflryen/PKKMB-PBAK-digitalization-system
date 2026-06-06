<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens; // <--- MESIN PENCETAK TOKEN (Ini yang kelupaan)

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, HasUuids; // <--- PASANG MESINNYA DI SINI

    protected $fillable = [
        'username_nim',
        'name',
        'role',
        'password',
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
}