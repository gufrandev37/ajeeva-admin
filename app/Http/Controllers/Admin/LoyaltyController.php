<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Customer;

class LoyaltyController extends Controller
{
    public function index()
    {
        $customers = Customer::with('loyalty')
            ->withCount('orders')
            ->withMax('orders','created_at') // for last activity
            ->latest()
            ->paginate(10);

        return view('admin.dashboard.loyalty.index', compact('customers'));
    }
}