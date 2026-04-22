<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProductFilterRequest;
use App\Models\Product;

class ProductController extends Controller
{
    public function index(ProductFilterRequest $request)
    {
        $perPage = $request->input('per_page', 15);
        
        $products = Product::query()
            ->with('category') 
            ->filter($request->validated())
            ->sort($request->input('sort'))
            ->paginate($perPage);
        
        return response()->json($products);
    }
}