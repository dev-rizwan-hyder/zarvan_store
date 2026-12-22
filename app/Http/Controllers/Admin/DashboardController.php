<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\Category;
use App\Models\Coupon;
use App\Models\StoreSetting;

class DashboardController extends Controller
{
    public function __invoke()
    {
        $totalRevenue = Order::where('payment_status', 'paid')->sum('total');
        $totalOrders = Order::count();
        $pendingOrders = Order::where('order_status', 'pending')->count();
        $totalProducts = Product::count();
        $lowStock = Product::where('stock', '<=', 5)->where('stock', '>', 0)->count();
        $recentOrders = Order::latest()->take(10)->get();

        return view('admin.dashboard', compact(
            'totalRevenue', 'totalOrders', 'pendingOrders', 'totalProducts', 'lowStock', 'recentOrders'
        ));
    }
}
