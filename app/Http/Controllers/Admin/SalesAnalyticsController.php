<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class SalesAnalyticsController extends Controller
{
    public function index(Request $request)
    {

        /*
        |--------------------------------------------------------------------------
        | FUTURE DATABASE QUERIES
        |--------------------------------------------------------------------------
        */

        /*
        $stats = [
            'totalSales'=>Order::sum('total'),
            'totalOrders'=>Order::count(),
            'newCustomers'=>User::whereMonth('created_at',now()->month)->count(),
            'avgOrderValue'=>Order::avg('total'),
            'codOrders'=>Order::where('payment_mode','COD')->count(),
            'onlineOrders'=>Order::where('payment_mode','ONLINE')->count(),
            'returns'=>Order::whereIn('status',['CANCELLED','RETURNED'])->count(),
            'productsSold'=>OrderItem::sum('qty')
        ];
        */
$liveVisitors = rand(800,1500);

        $stats = [
            'totalSales'=>3152,
            'totalOrders'=>9,
            'newCustomers'=>0,
            'avgOrderValue'=>350.22,
            'codOrders'=>6,
            'onlineOrders'=>3,
            'returns'=>0,
            'productsSold'=>5
        ];

        $salesChartData = [
            ['month'=>'Jan','total'=>9500],
            ['month'=>'Feb','total'=>11000],
            ['month'=>'Mar','total'=>10800],
            ['month'=>'Apr','total'=>13200],
            ['month'=>'May','total'=>15100],
            ['month'=>'Jun','total'=>16900],
            ['month'=>'Jul','total'=>16200],
        ];

        $categories = [
            ['name'=>'Toys','percent'=>45,'amount'=>324500,'color'=>'text-red-500'],
            ['name'=>'Baby Clothes','percent'=>32,'amount'=>231200,'color'=>'text-blue-500'],
            ['name'=>'Accessories','percent'=>15,'amount'=>108300,'color'=>'text-yellow-500'],
            ['name'=>'Books','percent'=>8,'amount'=>57800,'color'=>'text-green-500'],
        ];

        $topProducts = [
            ['name'=>'10 Items Gift Baby Set','sold'=>3],
            ['name'=>'sapna 1 rupee product','sold'=>2]
        ];

        $topBuyers = [
            ['name'=>'Sapna Pathak','orders'=>5,'spent'=>3152]
        ];

        $topStates = [
            ['name'=>'uttar pradesh','orders'=>4,'sales'=>2102],
            ['name'=>'delhi','orders'=>1,'sales'=>1050]
        ];

        $topCities = [
            ['name'=>'ghaziabad','orders'=>4,'sales'=>2102],
            ['name'=>'new delhi','orders'=>1,'sales'=>1050]
        ];

        $recentOrders = [
            ['id'=>'ORD009','customer'=>'Sapna Pathak','date'=>'11 Mar 2026','amount'=>473,'status'=>'PENDING'],
            ['id'=>'ORD008','customer'=>'Sapna Pathak','date'=>'27 Feb 2026','amount'=>1,'status'=>'SHIPPED'],
            ['id'=>'ORD007','customer'=>'Sapna Pathak','date'=>'27 Feb 2026','amount'=>1,'status'=>'PENDING'],
            ['id'=>'ORD006','customer'=>'Sapna Pathak','date'=>'27 Feb 2026','amount'=>1,'status'=>'READY_FOR_PICKUP'],
            ['id'=>'ORD005','customer'=>'Sapna Pathak','date'=>'27 Feb 2026','amount'=>1050,'status'=>'CONFIRMED'],
        ];

        return view('admin.dashboard.sales',compact(
            'liveVisitors',
            'stats',
            'salesChartData',
            'categories',
            'topProducts',
            'topBuyers',
            'topStates',
            'topCities',
            'recentOrders'
        ));
    }
}