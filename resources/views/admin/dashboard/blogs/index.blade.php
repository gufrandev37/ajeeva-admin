@extends('admin.layouts.app')

@section('content')

<div class="container-fluid">

    <div class="d-flex justify-content-between mb-3">
        <h4>Blogs</h4>
        <a href="{{ route('admin.blogs.create') }}" class="btn btn-primary">+ Add Blog</a>
    </div>

    <!-- Filters -->
    <form class="row mb-3">
        <div class="col-md-4">
            <input type="text" name="search" placeholder="Search..." class="form-control">
        </div>
        <div class="col-md-3">
            <select name="status" class="form-control">
                <option value="all">All</option>
                <option value="published">Published</option>
                <option value="draft">Draft</option>
            </select>
        </div>
        <div class="col-md-2">
            <button class="btn btn-dark">Filter</button>
        </div>
    </form>

    <div class="card shadow-sm">
        <div class="card-body table-responsive">

            <table class="table align-middle">
                <thead>
                    <tr>
                        <th>Image</th>
                        <th>Title</th>
                        <th>Status</th>
                        <th>Category</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($blogs as $blog)
                    <tr>
                        <td>
                            @if($blog->image)
                                <img src="{{ asset('storage/'.$blog->image) }}" width="60">
                            @endif
                        </td>
                        <td>{{ $blog->title }}</td>
                        <td>
                            <span class="badge bg-{{ $blog->status == 'published' ? 'success':'secondary' }}">
                                {{ $blog->status }}
                            </span>
                        </td>
                        <td>{{ $blog->category }}</td>

                        <td>
                            <a href="{{ route('admin.blogs.edit',$blog->id) }}" class="btn btn-sm btn-warning">Edit</a>

                            <form action="{{ route('admin.blogs.destroy',$blog->id) }}" method="POST" style="display:inline;">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-danger">Delete</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>

            </table>

            {{ $blogs->links() }}

        </div>
    </div>

</div>

@endsection