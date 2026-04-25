@extends('admin.layouts.app')

@section('content')

<div class="px-4 py-3" style="background:#f5f7fb; min-height:100vh;">

    <!-- HEADER -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-0">Edit Blog</h3>
            <small class="text-muted">Update your jewellery blog content</small>
        </div>
        <a href="{{ route('admin.blogs.index') }}" class="btn btn-light border">← Back</a>
    </div>

    <form action="{{ route('admin.blogs.update', $blog->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <!-- MAIN CARD -->
        <div class="card shadow-sm p-4 mb-4">

            <!-- TITLE -->
            <div class="mb-4">
                <label class="form-label fw-semibold">Blog Title</label>
                <input type="text" name="title"
                    value="{{ old('title', $blog->title) }}"
                    class="form-control form-control-lg"
                    placeholder="Enter blog title">
            </div>

            <!-- CATEGORY -->
            <div class="mb-4">
                <label class="form-label fw-semibold">Category</label>
                <input type="text" name="category"
                    value="{{ old('category', $blog->category) }}"
                    class="form-control"
                    placeholder="e.g. Gold, Diamond">
            </div>

            <!-- CONTENT -->
            <div class="mb-4">
                <label class="form-label fw-semibold">Content</label>
                <textarea name="content" rows="10"
                    class="form-control"
                    placeholder="Write your blog content...">{{ old('content', $blog->content) }}</textarea>
            </div>

        </div>

        <!-- IMAGE + STATUS -->
        <div class="card shadow-sm p-4 mb-4">

            <h5 class="fw-bold mb-3">Blog Settings</h5>

            <!-- IMAGE -->
            <div class="mb-4">
                <label class="form-label fw-semibold">Featured Image</label>

                @if($blog->image)
                    <div class="mb-2">
                        <img src="{{ asset('storage/'.$blog->image) }}"
                             class="img-fluid rounded"
                             style="max-height:200px;">
                    </div>
                @endif

                <input type="file" name="image" class="form-control">
            </div>

            <!-- STATUS -->
            <div>
                <label class="form-label fw-semibold">Status</label>
                <select name="status" class="form-select">
                    <option value="draft" {{ $blog->status == 'draft' ? 'selected' : '' }}>Draft</option>
                    <option value="published" {{ $blog->status == 'published' ? 'selected' : '' }}>Published</option>
                </select>
            </div>

        </div>

        <!-- SEO -->
        <div class="card shadow-sm p-4 mb-4">

            <h5 class="fw-bold mb-3">SEO Settings</h5>

            <div class="mb-3">
                <label class="form-label">Meta Title</label>
                <input type="text" name="meta_title"
                    value="{{ old('meta_title', $blog->meta_title) }}"
                    class="form-control">
            </div>

            <div>
                <label class="form-label">Meta Description</label>
                <textarea name="meta_description"
                    class="form-control"
                    rows="3">{{ old('meta_description', $blog->meta_description) }}</textarea>
            </div>

        </div>

        <!-- SUBMIT -->
        <div class="card shadow-sm p-3">
            <button class="btn btn-success w-100 py-2 fw-semibold">
                ✔ Update Blog
            </button>
        </div>

    </form>

</div>

@endsection