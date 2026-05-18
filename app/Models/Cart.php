<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * @mixin \Illuminate\Database\Eloquent\Builder
 * @mixin IdeHelperCart
 */
class Cart extends Model
{
    protected $fillable = ['amount', 'product_id', 'user_id'];

    public function product()
    {
        // 這裡要用 belongsTo，因為 cart 資料表裡面才有 product_id 欄位
        return $this->belongsTo(Product::class, 'product_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
