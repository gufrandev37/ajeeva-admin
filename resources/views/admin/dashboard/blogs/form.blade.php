@extends('admin.layouts.app')

@section('content')

<div class="container">

    <h4>Add Blog</h4>

    <form action="{{ route('admin.blogs.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="card p-4 shadow-sm">

            <div class="mb-3">
                <label>Title</label>
                <input name="title" class="form-control" required>
            </div>

            <div class="mb-3">
                <label>Category</label>
                <input name="category" class="form-control">
            </div>

            <div class="mb-3">
                <label>Image</label>
                <input type="file" name="image" class="form-control">
            </div>

            <div class="mb-3">
                <label>Content</label>
                <textarea name="content" rows="6" class="form-control"></textarea>
            </div>

            <div class="mb-3">
                <label>Status</label>
                <select name="status" class="form-control">
                    <option value="draft">Draft</option>
                    <option value="published">Published</option>
                </select>
            </div>

            <hr>

            <h5>SEO Settings</h5>

            <div class="mb-3">
                <label>Meta Title</label>
                <input name="meta_title" class="form-control">
            </div>

            <div class="mb-3">
                <label>Meta Description</label>
                <textarea name="meta_description" class="form-control"></textarea>
            </div>

            <button class="btn btn-success">Save</button>

        </div>

    </form>

</div>

@endsection