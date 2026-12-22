<?php

namespace App\Http\Controllers\Storefront;

use App\Http\Controllers\Controller;
use App\Models\Order;

class AccountController extends Controller
{
    public function orders()
    {
        $orders = Order::where('user_id', auth()->id())->latest()->paginate(10);

        return view('storefront.account.orders', compact('orders'));
    }

    public function show(Order $order)
    {
        if ($order->user_id !== auth()->id()) {
            abort(403);
        }

        $order->load('items');

        return view('storefront.account.order-detail', compact('order'));
    }
}
