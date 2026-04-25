<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class SizeController extends Controller
{

    public function index()
    {
        $sizes = [6,7,8,9,10,11,12];

        return view('admin.dashboard.filters.size', compact('sizes'));
    }


    public function store(Request $request)
    {
        return redirect()->back()->with('success','Size added');
    }


    public function edit($id)
    {
        return response()->json([
            'id'=>$id,
            'size'=>7
        ]);
    }


    public function update(Request $request,$id)
    {
        return redirect()->back()->with('success','Size updated');
    }


    public function destroy($id)
    {
        return redirect()->back()->with('success','Size deleted');
    }

}