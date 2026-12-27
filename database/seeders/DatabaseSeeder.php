<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Coupon;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\StoreSetting;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        // Users
        $admin = User::create([
            'name' => 'Admin User',
            'email' => 'admin@store.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'phone' => '555-0100',
            'address' => '123 Admin St, Admin City',
        ]);

        $customer = User::create([
            'name' => 'Customer User',
            'email' => 'customer@store.com',
            'password' => Hash::make('password'),
            'role' => 'customer',
            'phone' => '555-0200',
            'address' => '456 Customer Ave, Customer Town',
        ]);

        // Store settings
        StoreSetting::insert([
            ['key' => 'store_name', 'value' => 'ZARVAN'],
            ['key' => 'currency_symbol', 'value' => 'SAR'],
            ['key' => 'shipping_fee', 'value' => '250'],
            ['key' => 'free_shipping_over', 'value' => '5000'],
            ['key' => 'contact_email', 'value' => 'support@zarvan.com'],
            ['key' => 'contact_phone', 'value' => '555-0100'],
            ['key' => 'address', 'value' => '789 Store Blvd, Store City'],
            ['key' => 'hero_eyebrow', 'value' => 'COLLECTION 2026'],
            ['key' => 'hero_title', 'value' => 'Objects of Modern Form.'],
            ['key' => 'hero_subtitle', 'value' => 'Architectural essentials across tech, apparel, and living.'],
            ['key' => 'hero_cta', 'value' => 'Explore Collection'],
            ['key' => 'marquee_text', 'value' => 'ZARVAN • MULTI-CATEGORY FLAGSHIP • EXPRESS SHIPPING • NEW ARRIVALS • USE CODE WELCOME10 •'],
            ['key' => 'promo_eyebrow', 'value' => 'Private Invitation'],
            ['key' => 'promo_title', 'value' => 'Ten percent off your first order.'],
            ['key' => 'promo_subtitle', 'value' => 'Experience the flagship collection across electronics, tailored apparel, and architectural homeware.'],
            ['key' => 'promo_code', 'value' => 'WELCOME10'],
        ]);

        // Categories
        $electronics = Category::create(['name' => 'Electronics', 'slug' => 'electronics', 'image' => 'categories/cat-electronics.jpg', 'is_active' => true]);
        $fashion = Category::create(['name' => 'Fashion', 'slug' => 'fashion', 'image' => 'categories/cat-fashion.jpg', 'is_active' => true]);
        $home = Category::create(['name' => 'Home & Kitchen', 'slug' => 'home-kitchen', 'image' => 'categories/cat-home.jpg', 'is_active' => true]);
        $grocery = Category::create(['name' => 'Groceries', 'slug' => 'groceries', 'image' => 'categories/cat-groceries.jpg', 'is_active' => true]);

        $phones = Category::create(['name' => 'Phones', 'slug' => 'phones', 'parent_id' => $electronics->id, 'is_active' => true]);
        $laptops = Category::create(['name' => 'Laptops', 'slug' => 'laptops', 'parent_id' => $electronics->id, 'is_active' => true]);
        $mens = Category::create(['name' => "Men's Clothing", 'slug' => 'mens-clothing', 'parent_id' => $fashion->id, 'is_active' => true]);
        $womens = Category::create(['name' => "Women's Clothing", 'slug' => 'womens-clothing', 'parent_id' => $fashion->id, 'is_active' => true]);
        $furniture = Category::create(['name' => 'Furniture', 'slug' => 'furniture', 'parent_id' => $home->id, 'is_active' => true]);
        $kitchen = Category::create(['name' => 'Kitchen', 'slug' => 'kitchen', 'parent_id' => $home->id, 'is_active' => true]);
        $pantry = Category::create(['name' => 'Pantry', 'slug' => 'pantry', 'parent_id' => $grocery->id, 'is_active' => true]);
        $dairy = Category::create(['name' => 'Dairy', 'slug' => 'dairy', 'parent_id' => $grocery->id, 'is_active' => true]);

        // Products
        $products = [
            [
                'category_id' => $phones->id,
                'name' => 'Smartphone X',
                'slug' => 'smartphone-x',
                'sku' => 'ELE-PHONE-001',
                'description' => 'Latest smartphone with amazing camera and battery life.',
                'price' => 45000,
                'sale_price' => 38500,
                'stock' => 50,
                'attributes' => ['Storage' => ['128GB', '256GB', '512GB'], 'Color' => ['Black', 'White', 'Blue']],
                'thumbnail' => 'products/thumbnails/phone.jpg',
                'is_active' => true,
            ],
            [
                'category_id' => $phones->id,
                'name' => 'Budget Phone',
                'slug' => 'budget-phone',
                'sku' => 'ELE-PHONE-002',
                'description' => 'Affordable smartphone for everyday use.',
                'price' => 18500,
                'sale_price' => null,
                'stock' => 30,
                'attributes' => ['Storage' => ['64GB', '128GB'], 'Color' => ['Black', 'Blue']],
                'thumbnail' => 'products/thumbnails/budget-phone.jpg',
                'is_active' => true,
            ],
            [
                'category_id' => $laptops->id,
                'name' => 'Pro Laptop',
                'slug' => 'pro-laptop',
                'sku' => 'ELE-LAPTOP-001',
                'description' => 'Powerful laptop for professionals and creators.',
                'price' => 44000,
                'sale_price' => 39900,
                'stock' => 20,
                'attributes' => ['RAM' => ['16GB', '32GB'], 'Storage' => ['512GB', '1TB']],
                'thumbnail' => 'products/thumbnails/laptop.jpg',
                'is_active' => true,
            ],
            [
                'category_id' => $laptops->id,
                'name' => 'Gaming Laptop',
                'slug' => 'gaming-laptop',
                'sku' => 'ELE-LAPTOP-002',
                'description' => 'High-performance gaming laptop with RGB keyboard.',
                'price' => 45000,
                'sale_price' => null,
                'stock' => 10,
                'attributes' => ['RAM' => ['16GB', '32GB'], 'GPU' => ['RTX 3060', 'RTX 3070', 'RTX 4060']],
                'thumbnail' => 'products/thumbnails/gaming-laptop.jpg',
                'is_active' => true,
            ],
            [
                'category_id' => $mens->id,
                'name' => 'Cotton T-Shirt',
                'slug' => 'cotton-t-shirt',
                'sku' => 'FAS-MENS-001',
                'description' => 'Comfortable 100% cotton t-shirt.',
                'price' => 2950,
                'sale_price' => 2499,
                'stock' => 100,
                'attributes' => ['Size' => ['S', 'M', 'L', 'XL'], 'Color' => ['White', 'Black', 'Navy']],
                'thumbnail' => 'products/thumbnails/t-shirt.jpg',
                'is_active' => true,
            ],
            [
                'category_id' => $mens->id,
                'name' => 'Denim Jeans',
                'slug' => 'denim-jeans',
                'sku' => 'FAS-MENS-002',
                'description' => 'Classic fit denim jeans.',
                'price' => 5500,
                'sale_price' => null,
                'stock' => 60,
                'attributes' => ['Size' => ['28', '30', '32', '34', '36'], 'Color' => ['Blue', 'Black']],
                'thumbnail' => 'products/thumbnails/jeans.jpg',
                'is_active' => true,
            ],
            [
                'category_id' => $womens->id,
                'name' => 'Summer Dress',
                'slug' => 'summer-dress',
                'sku' => 'FAS-WOMEN-001',
                'description' => 'Light summer dress for warm weather.',
                'price' => 6200,
                'sale_price' => 4950,
                'stock' => 40,
                'attributes' => ['Size' => ['S', 'M', 'L', 'XL'], 'Color' => ['Floral', 'Red', 'Blue']],
                'thumbnail' => 'products/thumbnails/dress.jpg',
                'is_active' => true,
            ],
            [
                'category_id' => $womens->id,
                'name' => 'Wool Coat',
                'slug' => 'wool-coat',
                'sku' => 'FAS-WOMEN-002',
                'description' => 'Warm wool coat for winter.',
                'price' => 8500,
                'sale_price' => null,
                'stock' => 25,
                'attributes' => ['Size' => ['S', 'M', 'L'], 'Color' => ['Black', 'Camel', 'Gray']],
                'thumbnail' => 'products/thumbnails/coat.jpg',
                'is_active' => true,
            ],
            [
                'category_id' => $furniture->id,
                'name' => 'Office Chair',
                'slug' => 'office-chair',
                'sku' => 'HOME-FURN-001',
                'description' => 'Ergonomic office chair with lumbar support.',
                'price' => 11500,
                'sale_price' => 9800,
                'stock' => 15,
                'attributes' => ['Color' => ['Black', 'Gray'], 'Material' => ['Mesh', 'Leather']],
                'thumbnail' => 'products/thumbnails/chair.jpg',
                'is_active' => true,
            ],
            [
                'category_id' => $furniture->id,
                'name' => 'Dining Table',
                'slug' => 'dining-table',
                'sku' => 'HOME-FURN-002',
                'description' => 'Solid wood dining table for 6 people.',
                'price' => 12000,
                'sale_price' => null,
                'stock' => 5,
                'attributes' => ['Size' => ['6ft', '8ft'], 'Color' => ['Oak', 'Walnut']],
                'thumbnail' => 'products/thumbnails/table.jpg',
                'is_active' => true,
            ],
            [
                'category_id' => $kitchen->id,
                'name' => 'Coffee Maker',
                'slug' => 'coffee-maker',
                'sku' => 'HOME-KITCH-001',
                'description' => 'Programmable coffee maker with thermal carafe.',
                'price' => 7500,
                'sale_price' => 6200,
                'stock' => 25,
                'attributes' => ['Capacity' => ['12 cups'], 'Color' => ['Black', 'Silver']],
                'thumbnail' => 'products/thumbnails/coffee.jpg',
                'is_active' => true,
            ],
            [
                'category_id' => $kitchen->id,
                'name' => 'Blender',
                'slug' => 'blender',
                'sku' => 'HOME-KITCH-002',
                'description' => 'High-speed blender for smoothies.',
                'price' => 4800,
                'sale_price' => null,
                'stock' => 20,
                'attributes' => ['Power' => ['1000W', '1200W'], 'Color' => ['Red', 'Black', 'White']],
                'thumbnail' => 'products/thumbnails/blender.jpg',
                'is_active' => true,
            ],
            [
                'category_id' => $pantry->id,
                'name' => 'Pasta Package',
                'slug' => 'pasta-package',
                'sku' => 'GRO-PANTRY-001',
                'description' => '500g package of premium pasta.',
                'price' => 850,
                'sale_price' => null,
                'stock' => 200,
                'attributes' => ['Type' => ['Spaghetti', 'Penne', 'Fusilli'], 'Brand' => ['BrandA', 'BrandB']],
                'thumbnail' => 'products/thumbnails/pasta.jpg',
                'is_active' => true,
            ],
            [
                'category_id' => $dairy->id,
                'name' => 'Organic Milk',
                'slug' => 'organic-milk',
                'sku' => 'GRO-DAIRY-001',
                'description' => '1 gallon organic whole milk.',
                'price' => 1250,
                'sale_price' => null,
                'stock' => 50,
                'attributes' => ['Fat' => ['2%', 'Whole', 'Skim'], 'Size' => ['1 gallon']],
                'thumbnail' => 'products/thumbnails/milk.jpg',
                'is_active' => true,
            ],
        ];

        foreach ($products as $pData) {
            Product::create($pData);
        }

        // Coupon
        Coupon::create([
            'code' => 'WELCOME10',
            'type' => 'percent',
            'value' => 10.00,
            'min_order' => 3000.00,
            'max_uses' => null,
            'used_count' => 0,
            'expires_at' => now()->addYear(),
            'is_active' => true,
        ]);
    }
}
