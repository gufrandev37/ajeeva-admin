<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class MetalController extends Controller
{

    public function index()
    {
        $metals = [
            ['id'=>1,'name'=>'Gold','status'=>'active'],
            ['id'=>2,'name'=>'Rose Gold','status'=>'active'],
            ['id'=>3,'name'=>'White Gold','status'=>'active'],
            ['id'=>4,'name'=>'Silver','status'=>'active'],
            ['id'=>5,'name'=>'Platinum','status'=>'active'],
        ];

        return view('admin.dashboard.filters.metal', compact('metals'));
    }


    public function store(Request $request)
    {
        // later -> Metal::create($request->all());

        return redirect()->back()->with('success','Metal added successfully');
    }


    public function edit($id)
    {
        // later -> Metal::findOrFail($id)

        return response()->json([
            'id'=>$id,
            'name'=>'Gold'
        ]);
    }


    public function update(Request $request,$id)
    {
        // later -> Metal::find($id)->update()

        return redirect()->back()->with('success','Metal updated');
    }


    public function destroy($id)
    {
        // later -> Metal::destroy($id)

        return redirect()->back()->with('success','Metal deleted');
    }

}