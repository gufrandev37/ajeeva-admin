<?php


namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
class PurchaseController extends Controller
{
    public function index(Request $request)
    {
        // TODO:
        // $query = Purchase::latest();
        // if ($request->status && $request->status !== 'all')
        //     $query->where('purchase_status', $request->status);
        // $purchases = $query->paginate(10);

        $purchases = new \Illuminate\Pagination\LengthAwarePaginator([], 0, 10, 1, ['path' => route('admin.purchases.index')]);
        $filters   = ['status' => $request->input('status', 'all')];
        return view('admin.dashboard.purchases.index', compact('purchases', 'filters'));
    }

    public function show($id)
    {
        // TODO: $purchase = Purchase::findOrFail($id);
        return redirect()->route('admin.purchases.index');
    }

    public function edit($id)
    {
        // TODO: $purchase = Purchase::findOrFail($id);
        return redirect()->route('admin.purchases.index');
    }

    public function destroy($id)
    {
        // TODO: Purchase::findOrFail($id)->delete();
        return redirect()->route('admin.purchases.index')->with('success', 'Purchase deleted.');
    }
}
