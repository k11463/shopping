<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    protected $fillable = [
        'name',
        'email',
        'password',
        'role'
    ];

    protected $hidden = [
        'password',
        'remember_token'
    ];

    protected function casts(): array
    {
        return ['password' => 'hashed'];
    }

    // 賣家部分
    public function products()
    {
        return $this->hasMany(Product::class);
    }

    // 買家部分
    public function orders()
    {
        return $this->hasMany(Order::class);
    }
}