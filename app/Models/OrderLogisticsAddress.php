<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderLogisticsAddress extends Model
{
    protected $fillable = [
        'receiver_name',
        'receiver_phone',
        'logistics_sub_type',
        'receive_address',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }
}
