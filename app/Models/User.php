<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory; // DatabaseSeeder生成seed用
use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Sanctum\HasApiTokens;

/**
 * @mixin \Illuminate\Database\Eloquent\Builder
 * @mixin IdeHelperUser
 */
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
        // 'remember_token'
    ];

    protected function casts(): array
    {
        return ['password' => 'hashed'];
    }

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    public function roles()
    {
        return $this->belongsToMany(Role::class);
    }

    public function shop()
    {
        return $this->hasOne(Shop::class);
    }

    public function carts()
    {
        return $this->hasMany(Cart::class);
    }

    public function shipping_address()
    {
        return $this->hasMany(UserShippingAddress::class);
    }

    public function comments()
    {
        return $this->hasMany(OrderComment::class);
    }
}