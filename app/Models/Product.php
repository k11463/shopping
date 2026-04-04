<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class Product extends Model
{
    use HasUuids;
    
    protected $fillable = [
        'title',
        'description',
        'price',
        'stock',
        'category_id',
        'user_id',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function images()
    {
        return $this->hasMany(ProductImage::class);
    }

    protected $casts = [
        'price' => 'integer'
    ];

    protected static function booted()
    {
        static::saving(function ($product){
            $product->price = floor($product->price);
        });
    }
}
