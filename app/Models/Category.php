<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * @mixin \Illuminate\Database\Eloquent\Builder
 * @mixin IdeHelperCategory
 */
class Category extends Model
{
    protected $fillable = ['name', 'parent_id'];

    public function products()
    {
        return $this->hasMany(Product::class);
    }

    public function children()
    {
        return $this->hasMany(Category::class, 'parent_id');
    }

    // 可以一次撈到所有的子層級
    public function childrens()
    {
        return $this->children()->with('childrens')->orderBy('sort_order', 'asc');
    }

    public function parent()
    {
        return $this->belongsTo(Category::class, 'parent_id');
    }
    
    public function parents()
    {
        return $this->parent()->with('parents');
    }
}
