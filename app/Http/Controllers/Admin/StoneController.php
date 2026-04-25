<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class StoneController extends Controller
{

    public function index()
    {
        $stones = [
            'Diamond',
            'Ruby',
            'Emerald',
            'Sapphire',
            'Pearl'
        ];

        return view('admin.dashboard.filters.stone', compact('stones'));
    }


    public function store(Request $request)
    {
        return redirect()->back()->with('success','Stone added');
    }


    public function edit($id)
    {
        return response()->json([
            'id'=>$id,
            'name'=>'Diamond'
        ]);
    }


    public function update(Request $request,$id)
    {
        return redirect()->back()->with('success','Stone updated');
    }


    public function destroy($id)
    {
        return redirect()->back()->with('success','Stone deleted');
    }

}