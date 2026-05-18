<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * @mixin \Illuminate\Database\Eloquent\Builder
 * @mixin IdeHelperProductImage
 */
class ProductImage extends Model
{
    protected $fillable = [
        'product_id',
        'path',
        'hash'
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
