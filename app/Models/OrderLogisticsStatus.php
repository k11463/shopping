<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderLogisticsStatus extends Model
{
    protected $fillable = [
        'status_msg'
    ];

    protected $casts = [
        'created_at' => 'datetime:Y-m-d H:i'
    ];

    public function items()
    {
        return $this->belongsTo(Order::class);
    }
}
