<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Blog;
use Illuminate\Support\Facades\Storage;

class BlogController extends Controller
{
    public function index(Request $request)
    {
        $query = Blog::query();

        // Search
        if ($request->search) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        // Status filter
        if ($request->status && $request->status != 'all') {
            $query->where('status', $request->status);
        }

        $blogs = $query->latest()->paginate(10);

        return view('admin.dashboard.blogs.index', compact('blogs'));
    }

    public function create()
    {
        return view('admin.dashboard.blogs.form');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required',
            'category' => 'nullable',
            'content' => 'required',
            'status' => 'required',
            'image' => 'nullable|image',
            'meta_title' => 'nullable',
            'meta_description' => 'nullable'
        ]);

        // Image upload
        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('blogs', 'public');
        }

        Blog::create($data);

        return redirect()->route('admin.blogs.index')->with('success', 'Blog created');
    }

    public function edit($id)
    {
        $blog = Blog::findOrFail($id);
        return view('admin.dashboard.blogs.edit', compact('blog'));
    }

    public function update(Request $request, $id)
    {
        $blog = Blog::findOrFail($id);

        $data = $request->validate([
            'title' => 'required',
            'category' => 'nullable',
            'content' => 'required',
            'status' => 'required',
            'image' => 'nullable|image',
            'meta_title' => 'nullable',
            'meta_description' => 'nullable'
        ]);

        if ($request->hasFile('image')) {
            if ($blog->image) {
                Storage::disk('public')->delete($blog->image);
            }
            $data['image'] = $request->file('image')->store('blogs', 'public');
        }

        $blog->update($data);

        return redirect()->route('admin.blogs.index')->with('success', 'Updated');
    }

    public function destroy($id)
    {
        $blog = Blog::findOrFail($id);

        if ($blog->image) {
            Storage::disk('public')->delete($blog->image);
        }

        $blog->delete();

        return back()->with('success', 'Deleted');
    }
}