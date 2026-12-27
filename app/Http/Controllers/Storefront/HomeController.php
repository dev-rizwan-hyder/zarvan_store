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
        $categories = Category::active()->root()->with(['children' => fn ($q) => $q->active()->withCount('products')])->withCount('products')->take(8)->get();
        $featured = Product::active()->with(['category', 'images'])->whereNotNull('sale_price')->take(8)->get();
        $latest = Product::active()->with(['category', 'images'])->latest()->take(10)->get();
        $bestSellers = Product::active()->with(['category', 'images'])->orderBy('stock', 'asc')->take(8)->get();
        $showcaseCat = $categories->first();
        $showcaseProducts = $showcaseCat
            ? Product::active()->with(['category', 'images'])
                ->whereIn('category_id', $showcaseCat->children->pluck('id')->push($showcaseCat->id))
                ->take(4)->get()
            : collect();
        $storeName = StoreSetting::getValue('store_name', 'ZARVAN');

        return view('storefront.home', compact(
            'categories', 'featured', 'latest', 'bestSellers',
            'showcaseCat', 'showcaseProducts', 'storeName'
        ));
    }
}
