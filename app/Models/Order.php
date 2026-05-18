<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

/**
 * @mixin IdeHelperOrder
 */
class Order extends Model
{
    protected static function boot()
    {
        parent::boot();
        static::creating(function ($model) {
            $model->order_no = 'M' . now()->format('YmdHis') . Str::random(4);
        });
    }

    // 時間格式自動轉型
    protected $casts = [
        'created_at' => 'datetime:Y-m-d H:i',
        'is_review' => 'boolean',
    ];

    // 強制所有日期在轉換時不進行 ISO8601 轉換 確保時間為台灣時間
    protected function serializeDate(\DateTimeInterface $date)
    {
        return $date->format('Y-m-d H:i:s');
    }

    protected $fillable = [
        'user_id',
        'total_price',
        'shop_id',
        'shipping_no'
    ];

    public function buyer()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function shop()
    {
        return $this->belongsTo(Shop::class);
    }

    public function status()
    {
        return $this->hasMany(OrderStatus::class);
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function logistics_statuses()
    {
        return $this->hasMany(OrderLogisticsStatus::class);
    }

    public function comments()
    {
        return $this->hasMany(OrderComment::class);
    }

    public function logistics_address()
    {
        return $this->hasOne(OrderLogisticsAddress::class);
    }
}
