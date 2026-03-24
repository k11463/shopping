<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function Index()
    {
        return response()->json(Product::with(['category', 'user'])->get());
    }
}
