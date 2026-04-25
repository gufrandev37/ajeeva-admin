@extends('admin.layouts.app')
@section('title','Add New Collection')

@section('content')

<div class="flex-1 overflow-y-auto p-6 bg-gray-100 min-h-screen">

<div class="max-w-5xl mx-auto">

<div class="bg-white rounded-xl shadow-md border border-gray-200 p-8">

{{-- HEADER --}}

<div class="flex justify-between items-center mb-8">

<h2 class="text-xl font-semibold text-gray-800">
{{ isset($collection) ? 'Edit Collection' : 'Add New Collection' }}
</h2>

</div>

<form
method="POST"
action="{{ isset($collection) ? route('admin.collections.update',$collection->id) : route('admin.collections.store') }}"
enctype="multipart/form-data"
class="space-y-10">

@csrf
@if(isset($collection))
@method('PUT')
@endif

{{-- BASIC DETAILS --}}

<div class="space-y-6">

<h3 class="font-semibold text-gray-700">
Basic Information
</h3>

<div class="grid md:grid-cols-2 gap-6">

{{-- NAME --}}

<div>

<label class="text-sm font-medium text-gray-600">
Collection Name
</label>

<input
type="text"
name="name"
value="{{ old('name',$collection->name ?? '') }}"
placeholder="e.g. Gold Jewelry"
class="w-full mt-2 border border-gray-300 rounded-md px-3 py-2 text-sm focus:ring-2 focus:ring-red-500">

<p class="text-xs text-gray-400 mt-1">
Displayed on the website
</p>

</div>

{{-- STATUS --}}

<div>

<label class="text-sm font-medium text-gray-600">
Status
</label>

<select
name="status"
class="w-full mt-2 border border-gray-300 rounded-md px-3 py-2 text-sm focus:ring-2 focus:ring-red-500">

<option value="active"
{{ old('status',$collection->status ?? '')=='active' ? 'selected' : '' }}>
Active
</option>

<option value="draft"
{{ old('status',$collection->status ?? '')=='draft' ? 'selected' : '' }}>
Draft
</option>

</select>

</div>

</div>

</div>

{{-- IMAGES --}}

<div class="space-y-6">

<h3 class="font-semibold text-gray-700">
Collection Images
</h3>

<div class="grid md:grid-cols-2 gap-6">

{{-- COLLECTION IMAGE --}}

<div>

<label class="text-sm font-medium text-gray-600">
Collection Thumbnail
</label>

<div class="mt-2 border-2 border-dashed border-gray-300 rounded-lg p-6 text-center">

<input type="file" name="thumbnail" onchange="previewImage(event,'thumbPreview')">

<img id="thumbPreview"
src="{{ isset($collection) && $collection->thumbnail ? asset('storage/'.$collection->thumbnail) : '' }}"
class="mt-2 w-24 h-24 object-cover rounded border">

@if(isset($collection) && $collection->thumbnail)

<img
src="{{ asset('storage/'.$collection->thumbnail) }}"
class="w-32 mt-4 mx-auto rounded">

@endif

</div>

</div>

{{-- BANNER IMAGE --}}

<div>

<label class="text-sm font-medium text-gray-600">
Collection Banner
</label>

<div class="mt-2 border-2 border-dashed border-gray-300 rounded-lg p-6 text-center">

<input type="file" name="banner" class="mt-3">

@if(isset($collection) && $collection->banner)

<img
src="{{ asset('storage/'.$collection->banner) }}"
class="w-full max-h-40 mt-4 object-cover rounded">

@endif

</div>

</div>

</div>

</div>

{{-- DESCRIPTION --}}

<div>

<h3 class="font-semibold text-gray-700 mb-3">
Description
</h3>

<textarea
name="description"
rows="4"
class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:ring-2 focus:ring-red-500">

{{ old('description',$collection->description ?? '') }}

</textarea>

</div>

{{-- SEO --}}

<div class="space-y-6">

<h3 class="font-semibold text-gray-700">
SEO Meta Details
</h3>

<div class="grid md:grid-cols-2 gap-6">

<div>

<label class="text-sm font-medium text-gray-600">
Meta Title
</label>

<input
type="text"
name="meta_title"
value="{{ old('meta_title',$collection->meta_title ?? '') }}"
class="w-full mt-2 border border-gray-300 rounded-md px-3 py-2 text-sm focus:ring-2 focus:ring-red-500">

</div>

<div>

<label class="text-sm font-medium text-gray-600">
Meta Keywords
</label>

<input
type="text"
name="meta_keywords"
value="{{ old('meta_keywords',$collection->meta_keywords ?? '') }}"
class="w-full mt-2 border border-gray-300 rounded-md px-3 py-2 text-sm focus:ring-2 focus:ring-red-500">

</div>

</div>

<div>

<label class="text-sm font-medium text-gray-600">
Meta Description
</label>

<textarea
name="meta_description"
rows="3"
class="w-full mt-2 border border-gray-300 rounded-md px-3 py-2 text-sm focus:ring-2 focus:ring-red-500">

{{ old('meta_description',$collection->meta_description ?? '') }}

</textarea>

</div>

</div>

{{-- ACTION BUTTONS --}}

<div class="flex justify-end gap-4 pt-6 border-t">

<a href="{{ route('admin.collections.index') }}"
class="px-5 py-2.5 bg-gray-200 hover:bg-gray-300 rounded-md text-sm">

Cancel

</a>

<button
type="submit"
class="px-6 py-2.5 bg-red-500 hover:bg-red-600 text-white rounded-md text-sm shadow">

{{ isset($collection) ? 'Update Collection' : 'Save Collection' }}

</button>

</div>

</form>

</div>

</div>

</div>

@endsection
