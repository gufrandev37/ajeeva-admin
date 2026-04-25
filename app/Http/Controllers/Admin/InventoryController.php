<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category; // also needed for filters
// Future
// use App\Models\Product;

class InventoryController extends Controller
{
public function index(Request $request)
{
    $query = Product::with(['category','collection']);

    // 🔍 SEARCH
    if($request->search){
        $query->where(function($q) use ($request){
            $q->where('name','like','%'.$request->search.'%')
              ->orWhere('sku','like','%'.$request->search.'%');
        });
    }

    // 📂 CATEGORY FILTER
    if($request->category){
        $query->where('category_id',$request->category);
    }

    // ⚙️ METAL FILTER
    if($request->metal){
        $query->where('metal',$request->metal);
    }

    // 💎 PURITY FILTER
    if($request->purity){
        $query->where('purity',$request->purity);
    }

    // 📦 STOCK STATUS FILTER
    if($request->stock_status){
        if($request->stock_status == 'in_stock'){
            $query->where('stock','>',2);
        }
        elseif($request->stock_status == 'low_stock'){
            $query->whereBetween('stock',[1,2]);
        }
        elseif($request->stock_status == 'out_stock'){
            $query->where('stock',0);
        }
    }

    $products = $query->latest()->paginate(10);

    $categories = Category::all();

    return view('admin.dashboard.inventory.index',compact('products','categories'));
}

}