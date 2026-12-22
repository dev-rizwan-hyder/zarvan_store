<?php

namespace App\Http\Controllers\Storefront;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function __invoke(string $slug)
    {
        $product = Product::active()->with(['category', 'images'])->where('slug', $slug)->firstOrFail();

        return view('storefront.product', compact('product'));
    }
}
