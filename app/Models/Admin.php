<?php

namespace App\Models;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

class Admin extends Authenticatable
{
     use Notifiable;
     use HasRoles;

    protected $fillable = [
        'name',
        'email',
        'password',
        'address',
        'phone',
        'img',
        'role'
    ];

    protected $hidden = [
        'password'
    ];

    protected function casts(): array
    {
        return [

            'password' => 'hashed',
        ];
    }
}
