<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * @mixin \Illuminate\Database\Eloquent\Builder
 * @mixin IdeHelperRole
 */
class Role extends Model
{
    protected $fillable = [
        'name',
        'displayName'
    ];

    public function users()
    {
        return $this->belongsToMany(User::class);
    }
}
