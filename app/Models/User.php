<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory; // DatabaseSeeder生成seed用
use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable implements MustVerifyEmail
{
    use HasApiTokens;

    protected $fillable = [
        'name',
        'nick_name',
        'email',
        'password',
        'phone',
        'address',
        'avatar'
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

    public function roles()
    {
        return $this->belongsToMany(Role::class);
    }
}