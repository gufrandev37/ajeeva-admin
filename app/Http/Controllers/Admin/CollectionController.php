<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Collection;
use Illuminate\Support\Facades\Storage;

class CollectionController extends Controller
{

    /*
    =============================
    COLLECTION LIST
    =============================
    */
    public function index()
    {
        $collections = Collection::withCount(['categories','products'])
                        ->latest()
                        ->paginate(10);

        return view(
            'admin.dashboard.collections.index',
            compact('collections')
        );
    }



    /*
    =============================
    CREATE PAGE
    =============================
    */
    public function create()
    {
        return view('admin.dashboard.collections.create');
    }



    /*
    =============================
    STORE COLLECTION
    =============================
    */
    public function store(Request $request)
    {

        $request->validate([
            'name' => 'required|string|max:255',
            'status' => 'required'
        ]);


        /*
        =============================
        IMAGE UPLOADS
        =============================
        */

        $thumbnail = null;

        if($request->hasFile('thumbnail')){
            $thumbnail = $request->file('thumbnail')
                        ->store('collections','public');
        }


        $banner = null;

        if($request->hasFile('banner')){
            $banner = $request->file('banner')
                    ->store('collections','public');
        }



        /*
        =============================
        GENERATE COLLECTION ID
        =============================
        */

        $last = Collection::latest()->first();

        $number = $last
            ? intval(substr($last->collection_id,3)) + 1
            : 1;

        $collectionId = 'COL'.str_pad($number,3,'0',STR_PAD_LEFT);



        /*
        =============================
        SAVE COLLECTION
        =============================
        */

        Collection::create([

            'collection_id' => $collectionId,

            'name' => $request->name,

            'thumbnail' => $thumbnail,

            'banner' => $banner,

            'description' => $request->description,

            'meta_title' => $request->meta_title,

            'meta_keywords' => $request->meta_keywords,

            'meta_description' => $request->meta_description,

            'status' => $request->status

        ]);


        return redirect()
            ->route('admin.collections.index')
            ->with('success','Collection created successfully');

    }



    /*
    =============================
    SHOW COLLECTION (AJAX FOR MODAL)
    =============================
    */
    public function show($id)
    {

        $collection = Collection::withCount(['categories','products'])
                        ->findOrFail($id);

        return response()->json([

            'name' => $collection->name,

            'id' => $collection->collection_id,

            'status' => $collection->status,

            'thumbnail' => $collection->thumbnail
                ? asset('storage/'.$collection->thumbnail)
                : null,

            'banner' => $collection->banner
                ? asset('storage/'.$collection->banner)
                : null,

            'description' => $collection->description,

            'meta_title' => $collection->meta_title,

            'meta_keywords' => $collection->meta_keywords,

            'meta_description' => $collection->meta_description,

            'created' => $collection->created_at->format('d M Y'),

            'categories' => $collection->categories_count,

            'products' => $collection->products_count

        ]);

    }



    /*
    =============================
    EDIT COLLECTION
    =============================
    */
    public function edit($id)
    {
        $collection = Collection::findOrFail($id);

        return view(
            'admin.dashboard.collections.create',
            compact('collection')
        );
    }



    /*
    =============================
    UPDATE COLLECTION
    =============================
    */
    public function update(Request $request, $id)
    {

        $collection = Collection::findOrFail($id);


        $request->validate([
            'name' => 'required|string|max:255',
            'status' => 'required'
        ]);


        /*
        =============================
        THUMBNAIL UPDATE
        =============================
        */

        $thumbnail = $collection->thumbnail;

        if($request->hasFile('thumbnail')){

            if($collection->thumbnail){
                Storage::disk('public')->delete($collection->thumbnail);
            }

            $thumbnail = $request->file('thumbnail')
                        ->store('collections','public');
        }



        /*
        =============================
        BANNER UPDATE
        =============================
        */

        $banner = $collection->banner;

        if($request->hasFile('banner')){

            if($collection->banner){
                Storage::disk('public')->delete($collection->banner);
            }

            $banner = $request->file('banner')
                    ->store('collections','public');
        }



        /*
        =============================
        UPDATE DATA
        =============================
        */

        $collection->update([

            'name' => $request->name,

            'thumbnail' => $thumbnail,

            'banner' => $banner,

            'description' => $request->description,

            'meta_title' => $request->meta_title,

            'meta_keywords' => $request->meta_keywords,

            'meta_description' => $request->meta_description,

            'status' => $request->status

        ]);


        return redirect()
            ->route('admin.collections.index')
            ->with('success','Collection updated successfully');

    }



    /*
    =============================
    DELETE COLLECTION
    =============================
    */
    public function destroy($id)
    {

        $collection = Collection::findOrFail($id);

        if($collection->thumbnail){
            Storage::disk('public')->delete($collection->thumbnail);
        }

        if($collection->banner){
            Storage::disk('public')->delete($collection->banner);
        }

        $collection->delete();


        return redirect()
            ->route('admin.collections.index')
            ->with('success','Collection deleted successfully');

    }

}