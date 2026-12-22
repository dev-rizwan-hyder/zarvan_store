<?php

namespace App\Http\Controllers\Storefront;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\StoreSetting;

class HomeController extends Controller
{
    public function __invoke()
    {
        $categories = Category::active()->root()->withCount('products')->take(6)->get();
        $featured = Product::active()->with('category')->where('sale_price', '!=', null)->take(8)->get();
        $latest = Product::active()->with('category')->latest()->take(12)->get();
        $storeName = StoreSetting::getValue('store_name', 'ZARVAN');

        return view('storefront.home', compact('categories', 'featured', 'latest', 'storeName'));
    }
}
