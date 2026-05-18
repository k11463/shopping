<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * @mixin \Illuminate\Database\Eloquent\Builder
 * @mixin IdeHelperVerificationCode
 */
class VerificationCode extends Model
{
    protected $fillable = [
        'type',
        'key',
        'code',
        'expires_at',
    ];

    // 這會把 expires_at 從字串自動轉成 Carbon 物件
    // 就能直接寫 $code->expires_at->isPast() 來判斷有沒有過期
    protected $casts = [
        'expires_at' => 'datetime',
    ];
}
