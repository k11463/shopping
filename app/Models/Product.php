<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

/**
 * @mixin \Illuminate\Database\Eloquent\Builder
 * @mixin IdeHelperProduct
 */
class Product extends Model
{
    use HasUuids;
    
    protected $fillable = [
        'title',
        'description',
        'price',
        'stock',
        'category_id',
        'shop_id',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function shop()
    {
        return $this->belongsTo(Shop::class);
    }

    public function images()
    {
        return $this->hasMany(ProductImage::class);
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    protected $casts = [
        'price' => 'integer',
        'created_at' => 'datetime:Y-m-d H:i',
    ];

    protected static function booted()
    {
        static::saving(function ($product){
            $product->price = floor($product->price);
        });
    }

    // 反向查詢這個商品被加入多少個購物車用
    public function carts()
    {
        return $this->hasMany(Cart::class);
    }

    public function comments()
    {
        return $this->hasMany(OrderComment::class);
    }
}
