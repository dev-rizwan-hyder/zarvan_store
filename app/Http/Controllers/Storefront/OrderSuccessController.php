<?php

namespace App\Http\Controllers\Storefront;

use App\Http\Controllers\Controller;
use App\Models\Order;

class OrderSuccessController extends Controller
{
    public function __invoke(string $order_number)
    {
        $order = Order::where('order_number', $order_number)->with('items')->firstOrFail();

        return view('storefront.order-success', compact('order'));
    }
}
