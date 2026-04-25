<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Collection;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{

public function index(Request $request)
{
    $query = Product::with(['collection','category']);

    // SEARCH
    if($request->search){
        $query->where(function($q) use ($request){
            $q->where('name','like','%'.$request->search.'%')
              ->orWhere('product_id','like','%'.$request->search.'%')
              ->orWhere('sku','like','%'.$request->search.'%');
        });
    }

    // COLLECTION FILTER
    if($request->collection){
        $query->where('collection_id',$request->collection);
    }

    // CATEGORY FILTER
    if($request->category){
        $query->where('category_id',$request->category);
    }

    // METAL FILTER
    if($request->metal){
        $query->where('metal',$request->metal);
    }

    // PURITY FILTER
    if($request->purity){
        $query->where('purity',$request->purity);
    }

    // STONES FILTER
    if($request->stones){
        $query->where('stones',$request->stones);
    }

    // SIZE FILTER
    if($request->size){
        $query->where('size',$request->size);
    }

    $products = $query->latest()->paginate(10)->withQueryString();

    // Existing data
    $collections = Collection::all();
    $categories = Category::all();

    // Dynamic filter values
    $metals = Product::select('metal')->distinct()->pluck('metal');
    $purities = Product::select('purity')->distinct()->pluck('purity');
    $stones = Product::select('stones')->distinct()->pluck('stones');
    $sizes = Product::select('size')->distinct()->pluck('size');

    return view('admin.dashboard.products.index',compact(
        'products',
        'collections',
        'categories',
        'metals',
        'purities',
        'stones',
        'sizes'
    ));
}

    public function create()
    {

        $collections = Collection::all();
        $categories = Category::all();

        return view('admin.dashboard.products.create',compact(
            'collections','categories'
        ));
    }


    public function store(Request $request)
    {

        $request->validate([
            'name'=>'required',
            'sku'=>'required|unique:products',
            'collection_id'=>'required',
            'category_id'=>'required',
            'price'=>'nullable|numeric',
            'thumbnail'=>'nullable|image'
        ]);


        // Generate Product ID
        $last = Product::latest()->first();

        if($last){
            $num = intval(substr($last->product_id,3)) + 1;
        }else{
            $num = 1;
        }

        $product_id = 'PRD'.str_pad($num,3,'0',STR_PAD_LEFT);


        // Upload Image
        $thumbnail = null;

        if($request->hasFile('thumbnail')){
            $thumbnail = $request->file('thumbnail')
                        ->store('products','public');
        }


        Product::create([

            'product_id'=>$product_id,
            'name'=>$request->name,
            'sku'=>$request->sku,
            'collection_id'=>$request->collection_id,
            'category_id'=>$request->category_id,
            'thumbnail'=>$thumbnail,
            'metal'=>$request->metal,
            'purity'=>$request->purity,
            'weight'=>$request->weight,
            'price'=>$request->price,
            'status'=>$request->status
        ]);


        return redirect()
            ->route('admin.products.index')
            ->with('success','Product created successfully');
    }
    public function show($id)
{
    $product = Product::with(['collection','category'])->findOrFail($id);

    return view('admin.dashboard.products.show', compact('product'));
}
public function edit($id)
{
    $product = Product::findOrFail($id);

    $collections = Collection::all();
    $categories = Category::all();

    return view('admin.dashboard.products.edit', compact(
        'product',
        'collections',
        'categories'
    ));
}

public function update(Request $request, $id)
{

    $product = Product::findOrFail($id);

    $request->validate([
        'name' => 'required',
        'sku' => 'required|unique:products,sku,'.$product->id,
        'collection_id' => 'required',
        'category_id' => 'required',
        'price' => 'nullable|numeric'
    ]);


    $thumbnail = $product->thumbnail;

    if($request->hasFile('thumbnail')){

        $thumbnail = $request->file('thumbnail')
                    ->store('products','public');
    }


    $product->update([

        'name' => $request->name,
        'sku' => $request->sku,
        'collection_id' => $request->collection_id,
        'category_id' => $request->category_id,
        'thumbnail' => $thumbnail,
        'metal' => $request->metal,
        'purity' => $request->purity,
        'weight' => $request->weight,
        'price' => $request->price,
        'status' => $request->status

    ]);


    return redirect()
            ->route('admin.products.index')
            ->with('success','Product updated successfully');
}


public function destroy($id)
{
    $product = Product::findOrFail($id);

    // Delete image if exists
    if ($product->thumbnail && Storage::disk('public')->exists($product->thumbnail)) {
        Storage::disk('public')->delete($product->thumbnail);
    }

    // Delete product
    $product->delete();

    return redirect()
            ->route('admin.products.index')
            ->with('success','Product deleted successfully');
}
}