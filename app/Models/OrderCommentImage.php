<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderCommentImage extends Model
{
    protected $fillable = [
        'path', 'hash', 'sort_order'
    ];

    public function comment()
    {
        return $this->belongsTo(OrderComment::class);
    }
}
