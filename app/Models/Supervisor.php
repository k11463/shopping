<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Sanctum\HasApiTokens;

class Supervisor extends Authenticatable
{
    use HasApiTokens;

    protected $fillable = [
        'name',
        'account',
        'password'
    ];

    protected $hidden = [
        'password',
        // 'remember_token'
    ];

    protected function casts(): array
    {
        return ['password' => 'hashed'];
    }
}
