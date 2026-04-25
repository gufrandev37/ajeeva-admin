<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

// Future use
// use App\Models\Customer;

class CustomerController extends Controller
{

    public function index(Request $request)
    {

        /*
        ============================================
        FUTURE DYNAMIC DATABASE QUERY
        Uncomment when migration + model created
        ============================================

        $query = Customer::query();

        if ($request->customer_id) {
            $query->where('customer_id', $request->customer_id);
        }

        if ($request->name) {
            $query->where('name', 'like', '%' . $request->name . '%');
        }

        if ($request->email) {
            $query->where('email', 'like', '%' . $request->email . '%');
        }

        if ($request->phone) {
            $query->where('phone', $request->phone);
        }

        if ($request->from) {
            $query->whereDate('created_at', '>=', $request->from);
        }

        if ($request->to) {
            $query->whereDate('created_at', '<=', $request->to);
        }

        if ($request->pincode) {
            $query->where('pincode', $request->pincode);
        }

        $customers = $query->paginate(10);

        return view('admin.customers.index', compact('customers'));
        */


        /*
        ============================================
        CURRENT STATIC DATA
        ============================================
        */

        $customers = [

            [
                'id' => 1,
                'customer_id' => 'CUST-ECB0',
                'name' => 'Vishesha Sanadhya',
                'phone' => '8651777446',
                'date' => '2025-09-08',
                'orders' => 0,
                'status' => true
            ],

            [
                'id' => 2,
                'customer_id' => 'CUST-3F45',
                'name' => 'Sunny',
                'phone' => '9910580488',
                'date' => '2025-09-11',
                'orders' => 0,
                'status' => true
            ],

            [
                'id' => 3,
                'customer_id' => 'CUST-622A',
                'name' => 'Mohit',
                'phone' => '966737130',
                'date' => '2025-09-29',
                'orders' => 0,
                'status' => true
            ],

            [
                'id' => 4,
                'customer_id' => 'CUST-B208',
                'name' => 'Mohit Kumar',
                'phone' => '96673713',
                'date' => '2025-10-04',
                'orders' => 0,
                'status' => true
            ],

            [
                'id' => 5,
                'customer_id' => 'CUST-5583',
                'name' => 'Vishesha Sanadhya',
                'phone' => '8941003522',
                'date' => '2025-10-31',
                'orders' => 0,
                'status' => true
            ],

            [
                'id' => 6,
                'customer_id' => 'CUST-55A6',
                'name' => 'Tushar',
                'phone' => '7253003781',
                'date' => '2025-10-31',
                'orders' => 0,
                'status' => true
            ],

            [
                'id' => 7,
                'customer_id' => 'CUST-55D5',
                'name' => 'asdfghghk',
                'phone' => '1234123412',
                'date' => '2025-10-31',
                'orders' => 0,
                'status' => true
            ],

            [
                'id' => 8,
                'customer_id' => 'CUST-55D8',
                'name' => 'Tarun',
                'phone' => '9354908685',
                'date' => '2025-10-31',
                'orders' => 0,
                'status' => true
            ]

        ];

        return view('admin.dashboard.customers.index', compact('customers'));

    }


    /*
    ============================================
    FUTURE METHODS
    ============================================
    */


    // View customer
    public function show($id)
    {
        // $customer = Customer::findOrFail($id);

        // return view('admin.customers.show', compact('customer'));
    }


    // Edit customer
    public function edit($id)
    {
        // $customer = Customer::findOrFail($id);

        // return view('admin.customers.edit', compact('customer'));
    }


    // Delete customer
    public function destroy($id)
    {
        // $customer = Customer::findOrFail($id);

        // $customer->delete();

        // return redirect()->back()->with('success','Customer deleted successfully');
    }


    // Add loyalty points
    public function addPoints(Request $request, $id)
    {
        // $customer = Customer::findOrFail($id);

        // $customer->points += $request->points;

        // $customer->save();

        // return back()->with('success','Points added successfully');
    }


    // Change status
    public function toggleStatus($id)
    {
        // $customer = Customer::findOrFail($id);

        // $customer->status = !$customer->status;

        // $customer->save();

        // return response()->json(['success'=>true]);
    }

}