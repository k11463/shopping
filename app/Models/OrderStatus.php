<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * @mixin IdeHelperOrderStatus
 */
class OrderStatus extends Model
{
    // 關閉自動維護 created_at, updated_at
    public $timestamps = false;

    protected $fillable = [
        'status'
    ];

    // 時間格式自動轉型
    protected $casts = [
        'status_time' => 'datetime:Y-m-d H:i'
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }
}
