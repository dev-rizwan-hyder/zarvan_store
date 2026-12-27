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

        $related = Product::active()
            ->with(['category', 'images'])
            ->where('id', '!=', $product->id)
            ->when($product->category_id, fn ($q) => $q->where('category_id', $product->category_id))
            ->take(4)
            ->get();

        if ($related->count() < 4) {
            $more = Product::active()
                ->with(['category', 'images'])
                ->where('id', '!=', $product->id)
                ->whereNotIn('id', $related->pluck('id'))
                ->latest()
                ->take(4 - $related->count())
                ->get();
            $related = $related->concat($more);
        }

        return view('storefront.product', compact('product', 'related'));
    }
}
