<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with('category');

        if ($request->filled('search')) {
            $query->where('name', 'like', '%'.$request->search.'%')
                ->orWhere('sku', 'like', '%'.$request->search.'%');
        }

        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        $products = $query->latest()->paginate(15)->withQueryString();
        $categories = Category::all();

        return view('admin.products.index', compact('products', 'categories'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('admin.products.form', compact('categories'));
    }

    private function normalizeOptionPrices(?array $raw): ?array
    {
        if (! is_array($raw) || empty($raw)) {
            return null;
        }

        $clean = [];
        foreach ($raw as $comboKey => $entry) {
            $key = trim((string) $comboKey);
            if ($key === '' || ! is_array($entry)) {
                continue;
            }
            $price = isset($entry['price']) && $entry['price'] !== '' && is_numeric($entry['price'])
                ? round((float) $entry['price'], 2)
                : null;
            $salePrice = isset($entry['sale_price']) && $entry['sale_price'] !== '' && is_numeric($entry['sale_price'])
                ? round((float) $entry['sale_price'], 2)
                : null;

            if ($price === null && $salePrice === null) {
                continue;
            }

            $clean[$key] = [
                'price' => $price,
                'sale_price' => ($salePrice !== null && $salePrice > 0) ? $salePrice : null,
            ];
        }

        return empty($clean) ? null : $clean;
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255',
            'sku' => 'required|string|max:100|unique:products,sku',
            'slug' => 'required|string|max:255|unique:products,slug',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'sale_price' => 'nullable|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'attributes' => 'nullable|array',
            'option_prices' => 'nullable|array',
            'thumbnail' => 'nullable|image|max:2048',
            'is_active' => 'boolean',
        ]);

        $data = [
            'category_id' => $validated['category_id'],
            'name' => $validated['name'],
            'slug' => Str::slug($validated['slug']),
            'sku' => $validated['sku'],
            'description' => $validated['description'] ?? null,
            'price' => $validated['price'],
            'sale_price' => $validated['sale_price'] ?? null,
            'stock' => $validated['stock'],
            'attributes' => $validated['attributes'] ?? null,
            'option_prices' => $this->normalizeOptionPrices($validated['option_prices'] ?? null),
            'is_active' => $request->boolean('is_active'),
        ];

        if ($request->hasFile('thumbnail')) {
            $data['thumbnail'] = $request->file('thumbnail')->store('products/thumbnails', 'public');
        }

        $product = Product::create($data);

        if ($request->hasFile('images')) {
            $sort = 0;
            foreach ($request->file('images') as $image) {
                \App\Models\ProductImage::create([
                    'product_id' => $product->id,
                    'path' => $image->store('products/gallery', 'public'),
                    'sort_order' => $sort++,
                ]);
            }
        }

        return redirect()->route('admin.products.index')->with('success', 'Product created.');
    }

    public function edit(Product $product)
    {
        $categories = Category::all();
        return view('admin.products.form', compact('product', 'categories'));
    }

    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255',
            'sku' => 'required|string|max:100|unique:products,sku,'.$product->id,
            'slug' => 'required|string|max:255|unique:products,slug,'.$product->id,
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'sale_price' => 'nullable|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'attributes' => 'nullable|array',
            'option_prices' => 'nullable|array',
            'thumbnail' => 'nullable|image|max:2048',
            'is_active' => 'boolean',
        ]);

        $data = [
            'category_id' => $validated['category_id'],
            'name' => $validated['name'],
            'slug' => Str::slug($validated['slug']),
            'sku' => $validated['sku'],
            'description' => $validated['description'] ?? null,
            'price' => $validated['price'],
            'sale_price' => $validated['sale_price'] ?? null,
            'stock' => $validated['stock'],
            'attributes' => $validated['attributes'] ?? null,
            'option_prices' => $this->normalizeOptionPrices($validated['option_prices'] ?? null),
            'is_active' => $request->boolean('is_active'),
        ];

        if ($request->hasFile('thumbnail')) {
            $data['thumbnail'] = $request->file('thumbnail')->store('products/thumbnails', 'public');
        }

        $product->update($data);

        if ($request->hasFile('images')) {
            $sort = 0;
            foreach ($request->file('images') as $image) {
                \App\Models\ProductImage::create([
                    'product_id' => $product->id,
                    'path' => $image->store('products/gallery', 'public'),
                    'sort_order' => $sort++,
                ]);
            }
        }

        return redirect()->route('admin.products.index')->with('success', 'Product updated.');
    }

    public function destroy(Product $product)
    {
        $product->delete();
        return redirect()->route('admin.products.index')->with('success', 'Product deleted.');
    }

    public function destroyImage(\App\Models\ProductImage $image)
    {
        $image->delete();
        return back()->with('success', 'Image deleted.');
    }
}
