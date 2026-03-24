<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory; // DatabaseSeeder生成seed用
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable implements MustVerifyEmail
{
    protected $fillable = [
        'email',
        'password',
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