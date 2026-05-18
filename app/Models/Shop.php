<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * @mixin \Illuminate\Database\Eloquent\Builder
 * @mixin IdeHelperShop
 */
class Shop extends Model
{
    protected $fillable = [
        'name', 'address', 'businessHours', 'avatar'
    ];

    protected $casts = [
        'businessHours' => 'array',
        'created_at' => 'datetime:Y-m-d H:i',
    ];

    public function owner()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function products()
    {
        return $this->hasMany(Product::class);
    }

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    public function comments()
    {
        return $this->hasManyThrough(
            OrderComment::class,  // 目標 model
            Product::class,       // 中間 model
            'shop_id',            // Product 的外鍵
            'product_id',         // OrderComment 的外鍵
            // 5. 當前 Model 的主鍵
            // 6. 中間 Model 的主鍵
        );
    }
}
