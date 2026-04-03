<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;

class CaterogyController extends Controller
{
    public function GetCategories()
    {
        $categories = Category::with('childrens')->whereNull('parent_id')->get();

        return response()->json(['categories' => $categories]);
    }
}
