<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
public function index(Request $request)
{
    $query = Order::with('customer');

    if ($request->status && $request->status !== 'all') {
        $query->where('order_status', $request->status);
    }

    if ($request->payment && $request->payment !== 'all') {
        $query->where('payment_status', $request->payment);
    }

    $orders = $query->latest()->paginate(10);

    return view('admin.dashboard.orders.index', compact('orders'));
}
}