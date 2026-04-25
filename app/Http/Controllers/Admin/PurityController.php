<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PurityController extends Controller
{

    public function index()
    {
        $purities = ['24K','22K','18K','14K'];

        return view('admin.dashboard.filters.purity', compact('purities'));
    }


    public function store(Request $request)
    {
        return redirect()->back()->with('success','Purity added');
    }


    public function edit($id)
    {
        return response()->json([
            'id'=>$id,
            'name'=>'22K'
        ]);
    }


    public function update(Request $request,$id)
    {
        return redirect()->back()->with('success','Purity updated');
    }


    public function destroy($id)
    {
        return redirect()->back()->with('success','Purity deleted');
    }

}