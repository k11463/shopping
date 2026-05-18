<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserShippingAddress extends Model
{
    protected $fillable = [
        'user_id',
        'receiver_name',
        'receiver_phone',
        'logistics_sub_type',
        'store_id',
        'store_name',
        'is_default',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
