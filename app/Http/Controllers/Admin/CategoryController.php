<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Collection;
use Illuminate\Http\Request;

class CategoryController extends Controller
{

/* =================================
   CATEGORY LIST
================================= */

public function index(Request $request)
{
    $query = Category::with('collection')
        ->withCount('products');

    if ($request->search) {
        $query->where('name','LIKE','%'.$request->search.'%');
    }

    if ($request->collection) {
        $query->where('collection_id',$request->collection);
    }

    $categories = $query
        ->orderBy('display_order')
        ->paginate(10);

    $collections = Collection::all();

    return view('admin.dashboard.categories.index', compact(
        'categories',
        'collections'
    ));
}


/* =================================
   CREATE PAGE
================================= */

public function create()
{
    $collections = Collection::all();

    return view('admin.dashboard.categories.create', compact('collections'));
}


/* =================================
   STORE CATEGORY
================================= */

public function store(Request $request)
{
    $request->validate([
        'name' => 'required|string|max:255',
        'collection_id' => 'required',
        'thumbnail' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        'banner' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096'
    ]);

    \DB::beginTransaction();

    try {

        // Upload Images
        $thumb = null;
        $banner = null;

        if ($request->hasFile('thumbnail')) {
            $thumb = $request->file('thumbnail')
                ->store('categories', 'public');
        }

        if ($request->hasFile('banner')) {
            $banner = $request->file('banner')
                ->store('categories', 'public');
        }

        // ✅ Correct Unique Category ID Generation
        $lastId = Category::selectRaw(
            "MAX(CAST(SUBSTRING(category_id, 4) AS UNSIGNED)) as max_id"
        )->value('max_id');

        $number = $lastId ? $lastId + 1 : 1;

        $cid = 'CAT' . str_pad($number, 3, '0', STR_PAD_LEFT);

        // Create Category
        Category::create([
            'category_id' => $cid,
            'collection_id' => $request->collection_id,
            'name' => $request->name,
            'thumbnail' => $thumb,
            'banner' => $banner,
            'meta_title' => $request->meta_title,
            'meta_keywords' => $request->meta_keywords,
            'meta_description' => $request->meta_description,
            'display_order' => $request->display_order ?? 0,
            'layout' => $request->layout ?? 'grid',
            'is_visible' => $request->has('is_visible') ? 1 : 0,
            'is_pinned' => $request->has('is_pinned') ? 1 : 0,
            'status' => $request->status ?? 'active'
        ]);

        \DB::commit();

        return redirect()
            ->route('admin.categories.index')
            ->with('success', 'Category Created Successfully');

    } catch (\Exception $e) {

        \DB::rollBack();

        return back()
            ->withInput()
            ->with('error', 'Something went wrong: ' . $e->getMessage());
    }
}

public function show(Category $category)
{
    $category->load('collection','products');

    return response()->json($category);
}


/* =================================
   EDIT PAGE
================================= */

public function edit(Category $category)
{
    $collections = Collection::all();

    return view('admin.categories.edit', compact(
        'category',
        'collections'
    ));
}


/* =================================
   UPDATE CATEGORY
================================= */

public function update(Request $request, Category $category)
{

    $request->validate([

        'name' => 'required|string|max:255',
        'thumbnail' => 'nullable|image|mimes:jpg,jpeg,png,webp',
        'banner' => 'nullable|image|mimes:jpg,jpeg,png,webp',

    ]);


    /*
    |-------------------------------------
    | Update Thumbnail
    |-------------------------------------
    */

    if ($request->hasFile('thumbnail')) {

        $thumbnail = $request->file('thumbnail')
            ->store('categories','public');

        $category->thumbnail = $thumbnail;
    }



    /*
    |-------------------------------------
    | Update Banner
    |-------------------------------------
    */

    if ($request->hasFile('banner')) {

        $banner = $request->file('banner')
            ->store('categories','public');

        $category->banner = $banner;
    }



    /*
    |-------------------------------------
    | Update Remaining Fields
    |-------------------------------------
    */

    $category->name = $request->name;

    $category->display_order = $request->display_order ?? 0;

    $category->layout = $request->layout ?? 'grid';

    $category->status = $request->status ?? 'active';



    $category->save();



    /*
    |-------------------------------------
    | Redirect Back
    |-------------------------------------
    */

    return redirect()
        ->route('admin.categories.index')
        ->with('success','Category updated successfully');

}

/* =================================
   DELETE CATEGORY
================================= */

public function destroy(Category $category)
{
    $category->delete();

    return redirect()
        ->back()
        ->with('success','Category Deleted');
}

}