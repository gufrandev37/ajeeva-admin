<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\User;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        // =========================
        // VIEW ALL FLAG
        // =========================
        $showAll = $request->has('all_orders');

        // =========================
        // STATS (NOW FULL + DYNAMIC)
        // =========================

        $totalSales = Order::where('payment_status', 'paid')->sum('total_amount');

        $totalOrders = Order::count();

        $newCustomers = User::whereDate('created_at', today())->count();

        $avgOrderValue = $totalOrders > 0
            ? round($totalSales / $totalOrders, 2)
            : 0;

        $codOrders = Order::where('payment_method', 'cod')->count();

        $onlineOrders = Order::where('payment_method', 'online')->count();

        // If no order_items table, keep 0
        $productsSold = 0;

        $stats = [
            [
                'title' => 'Total Sales',
                'value' => "₹" . number_format($totalSales, 2),
                'icon'  => 'rupee',
                'color' => 'primary'
            ],
            [
                'title' => 'Total Orders',
                'value' => $totalOrders,
                'icon'  => 'cart',
                'color' => 'warning'
            ],
            [
                'title' => 'New Customers',
                'value' => $newCustomers,
                'icon'  => 'users',
                'color' => 'pink'
            ],
            [
                'title' => 'Avg Order Value',
                'value' => "₹" . number_format($avgOrderValue, 2),
                'icon'  => 'graph',
                'color' => 'success'
            ],
            [
                'title' => 'COD Orders',
                'value' => $codOrders,
                'icon'  => 'rupee',
                'color' => 'secondary'
            ],
            [
                'title' => 'Online Orders',
                'value' => $onlineOrders,
                'icon'  => 'rupee',
                'color' => 'secondary'
            ],
            [
                'title' => 'Products Sold',
                'value' => $productsSold,
                'icon'  => 'rupee',
                'color' => 'secondary'
            ],
        ];

        // =========================
        // ORDERS (DYNAMIC)
        // =========================

        $recentOrders = Order::with('customer')
            ->latest()
            ->take(5)
            ->get();

        $allOrders = Order::with('customer')
            ->latest()
            ->paginate(10);

        // =========================
        // RETURN VIEW
        // =========================

        return view('admin.dashboard.index', compact(
            'stats',
            'recentOrders',
            'allOrders',
            'showAll'
        ));
    }
}