<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Coupon;

class CouponController extends Controller
{
    // =========================
    // LIST
    // =========================
    public function index()
    {
        $coupons = Coupon::latest()->paginate(10);
        return view('admin.dashboard.coupons.index', compact('coupons'));
    }

    // =========================
    // CREATE
    // =========================
    public function create()
    {
        return view('admin.dashboard.coupons.form');
    }

    // =========================
    // STORE
    // =========================
    public function store(Request $request)
    {
        $data = $this->validateData($request);

        // format & defaults
        $data['code'] = strtoupper($data['code']);
        $data['min_order_value'] = $data['min_order_value'] ?? 0;
      $data['is_active'] = $request->is_active == 1 ? 1 : 0;
        $data['first_purchase_only'] = $request->first_purchase_only == 1 ? 1 : 0;

        Coupon::create($data);

        return redirect()->route('admin.coupons.index')
            ->with('success', 'Coupon Created Successfully');
    }

    // =========================
    // EDIT
    // =========================
    public function edit($id)
    {
        $coupon = Coupon::findOrFail($id);
        return view('admin.dashboard.coupons.form', compact('coupon'));
    }

    // =========================
    // UPDATE
    // =========================
    public function update(Request $request, $id)
    {
        $coupon = Coupon::findOrFail($id);

        $data = $this->validateData($request, $id);

        // format & defaults
        $data['code'] = strtoupper($data['code']);
        $data['min_order_value'] = $data['min_order_value'] ?? 0;
      $data['is_active'] = $request->is_active == 1 ? 1 : 0;
       $data['first_purchase_only'] = $request->first_purchase_only == 1 ? 1 : 0;

        $coupon->update($data);

        return redirect()->route('admin.coupons.index')
            ->with('success', 'Coupon Updated Successfully');
    }

    // =========================
    // DELETE
    // =========================
    public function destroy($id)
    {
        Coupon::findOrFail($id)->delete();

        return back()->with('success', 'Coupon Deleted Successfully');
    }

    // =========================
    // VALIDATION (COMMON)
    // =========================
    private function validateData(Request $request, $id = null)
    {
        return $request->validate([
            'title' => 'required|string|max:255',

            'code' => 'required|string|max:100|unique:coupons,code,' . $id,

            'description' => 'nullable|string',

            'discount_type' => 'required|in:percentage,fixed',

            'discount_value' => 'required|numeric|min:0',

            'max_discount' => 'nullable|numeric|min:0',

            'min_order_value' => 'nullable|numeric|min:0',

            'applicable_on' => 'required|in:all,gold,silver,diamond,making_charges',

            'total_usage_limit' => 'nullable|integer|min:1',

            'usage_per_user' => 'nullable|integer|min:1',

            'visibility' => 'required|in:public,private',

            'platform' => 'required|in:web,app,both',

            'first_purchase_only' => 'nullable|boolean',
             'is_active' => 'required|in:0,1', 

            'start_date' => 'required|date',

            'expiry_date' => 'required|date|after:start_date',
        ]);
    }
}