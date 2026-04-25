<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->status;

        /*
        |--------------------------------------------------------------------------
        | FUTURE DATABASE QUERY (COMMENTED FOR NOW)
        |--------------------------------------------------------------------------
        
        $query = Payment::query();

        if($request->status){
            $query->where('status',$request->status);
        }

        if($request->method){
            $query->where('payment_method',$request->method);
        }

        if($request->search){
            $query->where(function($q) use ($request){
                $q->where('email','like','%'.$request->search.'%')
                  ->orWhere('phone','like','%'.$request->search.'%')
                  ->orWhere('payment_id','like','%'.$request->search.'%');
            });
        }

        $payments = $query->paginate(10);

        */

        $payments = collect([

            [
                "date"=>"3/11/2026, 6:21:13 PM",
                "amount"=>1,
                "status"=>"failed",
                "email"=>"sapipathak123@gmail.com",
                "phone"=>"8860409538",
                "method"=>"ONLINE",
                "payment_id"=>"19173000000143003",
                "ref"=>"ORD012"
            ],

            [
                "date"=>"3/11/2026, 6:21:10 PM",
                "amount"=>473,
                "status"=>"failed",
                "email"=>"sapipathak123@gmail.com",
                "phone"=>"8860409538",
                "method"=>"ONLINE",
                "payment_id"=>"19173000000142023",
                "ref"=>"ORD010"
            ],

            [
                "date"=>"3/11/2026, 5:57:53 PM",
                "amount"=>1,
                "status"=>"success",
                "email"=>"sapipathak123@gmail.com",
                "phone"=>"8860409538",
                "method"=>"ONLINE",
                "payment_id"=>"19173000000137043",
                "ref"=>"ORD011"
            ],

            [
                "date"=>"2/27/2026, 3:15:33 PM",
                "amount"=>1050,
                "status"=>"pending",
                "email"=>"sapipathak123@gmail.com",
                "phone"=>"8860409538",
                "method"=>"COD",
                "payment_id"=>"COD-1773231352136",
                "ref"=>"ORD005"
            ],

            [
                "date"=>"2/27/2026, 12:40:36 PM",
                "amount"=>1150,
                "status"=>"pending",
                "email"=>"sapipathak123@gmail.com",
                "phone"=>"8860409538",
                "method"=>"COD",
                "payment_id"=>"COD-1772176236423",
                "ref"=>"ORD003"
            ],

        ]);

        // Temporary filtering (UI purpose)
        if($status){
            $payments = $payments->where('status',$status);
        }

        return view('admin.dashboard.payments.index',compact('payments','status'));
    }
}