@extends('admin.layouts.app')
@section('title','Add Category')

@section('content')

<div class="flex-1 overflow-y-auto p-6 bg-gray-100 min-h-screen">

<div class="max-w-5xl mx-auto">

<div class="bg-white rounded-xl shadow-md border border-gray-200 p-8">


{{-- HEADER --}}
<div class="flex justify-between items-center mb-8">

<h2 class="text-xl font-semibold text-gray-800">
Add New Category
</h2>

<label class="flex items-center gap-2 text-sm text-gray-600">

<input type="checkbox"
name="status"
value="active"
checked
form="categoryForm"
class="rounded">

<span>Active</span>

</label>

</div>


<form id="categoryForm"
method="POST"
action="{{ route('admin.categories.store') }}"
enctype="multipart/form-data"
class="space-y-10">

@csrf


{{-- BASIC INFORMATION --}}
<div class="space-y-6">

<h3 class="font-semibold text-gray-700">
Basic Information
</h3>

<div class="grid md:grid-cols-2 gap-6">


{{-- CATEGORY NAME --}}
<div>

<label class="text-sm font-medium text-gray-600">
Category Name
</label>

<input
name="name"
type="text"
required
placeholder="e.g. Rings"
class="w-full mt-2 px-4 py-3 border border-gray-300 rounded-md focus:ring-2 focus:ring-red-500">

</div>



{{-- COLLECTION --}}
<div>

<label class="text-sm font-medium text-gray-600">
Select Collection
</label>

<select
name="collection_id"
required
class="w-full mt-2 px-4 py-3 border border-gray-300 rounded-md focus:ring-2 focus:ring-red-500">

<option value="">Choose Collection</option>

@foreach($collections as $collection)

<option value="{{ $collection->id }}">

{{ $collection->name }}

</option>

@endforeach

</select>

</div>

</div>

</div>



{{-- CATEGORY IMAGES --}}
<div class="space-y-6">

<h3 class="font-semibold text-gray-700">
Category Images
</h3>

<div class="grid md:grid-cols-2 gap-6">


{{-- CATEGORY THUMBNAIL --}}
<div>

<label class="text-sm font-medium text-gray-600">
Category Thumbnail
</label>

<div class="mt-2 border-2 border-dashed border-gray-300 rounded-lg p-6 text-center">

<p class="text-sm text-gray-500">
Drag & drop image
</p>

<p class="text-xs text-gray-400">
or click to upload
</p>

<input
type="file"
name="thumbnail"
class="mt-3">

</div>

</div>



{{-- CATEGORY BANNER --}}
<div>

<label class="text-sm font-medium text-gray-600">
Category Banner
</label>

<div class="mt-2 border-2 border-dashed border-gray-300 rounded-lg p-6 text-center">

<p class="text-sm text-gray-500">
Upload banner image
</p>

<p class="text-xs text-gray-400">
Recommended 1600x600
</p>

<input
type="file"
name="banner"
class="mt-3">

</div>

</div>

</div>

</div>



{{-- SEO SECTION --}}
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
name="meta_title"
type="text"
placeholder="Gold Rings - Buy Online"
class="w-full mt-2 px-4 py-3 border border-gray-300 rounded-md">

</div>


<div>

<label class="text-sm font-medium text-gray-600">
Meta Keywords
</label>

<input
name="meta_keywords"
type="text"
placeholder="gold ring, diamond ring"
class="w-full mt-2 px-4 py-3 border border-gray-300 rounded-md">

</div>

</div>


<div>

<label class="text-sm font-medium text-gray-600">
Meta Description
</label>

<textarea
name="meta_description"
rows="3"
placeholder="Explore our premium ring collection"
class="w-full mt-2 px-4 py-3 border border-gray-300 rounded-md"></textarea>

</div>

</div>



{{-- DISPLAY SETTINGS --}}
<div class="space-y-6">

<h3 class="font-semibold text-gray-700">
Display Settings
</h3>

<div class="grid md:grid-cols-2 gap-6">


<div>

<label class="text-sm font-medium text-gray-600">
Display Order
</label>

<input
name="display_order"
type="number"
value="0"
class="w-full mt-2 px-4 py-3 border border-gray-300 rounded-md">

</div>


<div>

<label class="text-sm font-medium text-gray-600">
Category Layout
</label>

<select
name="layout"
class="w-full mt-2 px-4 py-3 border border-gray-300 rounded-md">

<option value="grid">Grid</option>
<option value="list">List</option>

</select>

</div>

</div>


<div class="flex gap-6 text-sm">

<label class="flex items-center gap-2">

<input type="checkbox"
name="is_visible"
value="1"
checked>

Visible on Website

</label>


<label class="flex items-center gap-2">

<input type="checkbox"
name="is_pinned"
value="1">

Pin this Category

</label>

</div>

</div>



{{-- ACTION BUTTONS --}}
<div class="flex justify-end gap-4 pt-6 border-t">

<a href="{{ route('admin.categories.index') }}"
class="px-5 py-2.5 bg-gray-200 hover:bg-gray-300 rounded-md text-sm">

Cancel

</a>

<button
type="submit"
class="px-6 py-2.5 bg-red-500 hover:bg-red-600 text-white rounded-md text-sm shadow">

Add Category

</button>

</div>


</form>

</div>

</div>

</div>

@endsection