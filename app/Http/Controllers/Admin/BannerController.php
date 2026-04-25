<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Banner;

class BannerController extends Controller
{
    // =========================
    // INDEX (GROUPED)
    // =========================
    public function index()
    {
        $banners = Banner::orderBy('id','desc')
            ->get()
            ->groupBy('type');

        return view('admin.dashboard.banners.index', compact('banners'));
    }

    // =========================
    // STORE
    // =========================
public function store(Request $request)
{
    $request->validate([
        'type' => 'required',
        'title' => 'required',
        'web_image' => 'required|image',
        'mobile_image' => 'required|image',
    ]);

    $web = $request->file('web_image')->store('banners','public');
    $mobile = $request->file('mobile_image')->store('banners','public');

    Banner::create([
        'type' => $request->type,
        'theme' => $request->theme,
        'title' => $request->title,
        'description' => $request->description,
        'url' => $request->url,
        'web_image' => $web,
        'mobile_image' => $mobile,
        'status' => 1
    ]);

    return redirect()->route('admin.banners.index')
        ->with('success','Banner Added Successfully');
}

    // =========================
    // EDIT
    // =========================
        public function create()
    {
        return view('admin.dashboard.banners.form');
    }
    public function edit($id)
    {
        $banner = Banner::findOrFail($id);
        return view('admin.dashboard.banners.edit', compact('banner'));
    }

    // =========================
    // UPDATE
    // =========================
    public function update(Request $request, $id)
    {
        $banner = Banner::findOrFail($id);

        if($request->hasFile('web_image')){
            $banner->web_image = $request->file('web_image')->store('banners','public');
        }

        if($request->hasFile('mobile_image')){
            $banner->mobile_image = $request->file('mobile_image')->store('banners','public');
        }

        $banner->update($request->only([
            'type','theme','title','description','url','status'
        ]));

        return redirect()->route('admin.banners.index');
    }

    // =========================
    // DELETE
    // =========================
    public function destroy($id)
    {
        Banner::findOrFail($id)->delete();
        return back();
    }

    // =========================
    // DELAY PAGE
    // =========================
    public function delay()
    {
        $loginBanner = Banner::where('type','login')->first();
        $logoutBanner = Banner::where('type','logout')->first();

        return view('admin.dashboard.banners.delay', compact('loginBanner','logoutBanner'));
    }

    public function updateDelay(Request $request)
    {
        Banner::where('type','login')->update([
            'open_delay'=>$request->login_open,
            'close_delay'=>$request->login_close,
        ]);

        Banner::where('type','logout')->update([
            'open_delay'=>$request->logout_open,
            'close_delay'=>$request->logout_close,
        ]);

        return back()->with('success','Updated');
    }
}