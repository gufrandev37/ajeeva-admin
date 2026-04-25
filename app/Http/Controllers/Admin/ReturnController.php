<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ReturnController extends Controller
{
    public function index(Request $request)
    {
        // TODO:
        // $query = ReturnRequest::latest();
        // if ($request->status && $request->status !== 'all')
        //     $query->where('return_status', $request->status);
        // $returns = $query->paginate(10);

        $returns = new \Illuminate\Pagination\LengthAwarePaginator([], 0, 10, 1, ['path' => route('admin.returns.index')]);
        $filters = ['status' => $request->input('status', 'all')];
        return view('admin.dashboard.returns.index', compact('returns', 'filters'));
    }

    public function edit($id)
    {
        // TODO: $return = ReturnRequest::findOrFail($id);
        return redirect()->route('admin.returns.index');
    }

    public function destroy($id)
    {
        // TODO: ReturnRequest::findOrFail($id)->delete();
        return redirect()->route('admin.returns.index')->with('success', 'Return deleted.');
    }
}