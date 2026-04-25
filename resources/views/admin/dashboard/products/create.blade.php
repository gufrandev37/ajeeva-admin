@extends('admin.layouts.app')

@section('title','Add Product')

@section('content')

<div class="flex-1 overflow-y-auto p-6 bg-gray-100 min-h-screen">

<div class="bg-white rounded-xl shadow-sm border border-gray-200 p-8">

{{-- HEADER --}}
<div class="flex justify-between items-center mb-8">

<h2 class="text-xl font-semibold text-gray-800">
Add Jewelry Product
</h2>

</div>


<form method="POST"
action="{{ route('admin.products.store') }}"
enctype="multipart/form-data"
class="space-y-10">

@csrf


{{-- ================= DISPLAY OPTIONS ================= --}}
<div class="p-6 border rounded-xl space-y-5">

<h3 class="font-semibold text-gray-700">
Product Display Options
</h3>

<div class="flex gap-6 text-sm">

<label class="flex items-center gap-2">
<input type="checkbox" name="web" value="1" class="rounded">
Web
</label>

<label class="flex items-center gap-2">
<input type="checkbox" name="app" value="1" class="rounded">
App
</label>

<label class="flex items-center gap-2">
<input type="checkbox" name="featured" value="1" class="rounded">
Featured Product
</label>

<label class="flex items-center gap-2">
<input type="checkbox" name="homepage_featured" value="1" class="rounded">
Homepage Featured
</label>

</div>

</div>



{{-- ================= PROMOTIONS ================= --}}
<div class="p-6 border rounded-xl space-y-4">

<h3 class="font-semibold text-gray-700">
Product Promotions
</h3>

<div class="grid grid-cols-3 gap-4 text-sm">

<label><input type="checkbox" name="promotion[]" value="new_arrival"> New Arrival</label>

<label><input type="checkbox" name="promotion[]" value="best_seller"> Best Seller</label>

<label><input type="checkbox" name="promotion[]" value="trending"> Trending Jewelry</label>

<label><input type="checkbox" name="promotion[]" value="limited"> Limited Edition</label>

<label><input type="checkbox" name="promotion[]" value="deal"> Deal of the Day</label>

<label><input type="checkbox" name="promotion[]" value="wedding"> Wedding Collection</label>

</div>

</div>



{{-- ================= MEDIA ================= --}}
<div class="p-6 border rounded-xl space-y-4">

<h3 class="font-semibold text-gray-700">
Product Media
</h3>

<input
type="file"
name="thumbnail"
class="border border-gray-300 rounded-md p-2 w-full">

</div>



{{-- ================= BASIC INFORMATION ================= --}}
<div class="p-6 border rounded-xl space-y-6">

<h3 class="font-semibold text-gray-700">
Basic Product Information
</h3>

<div class="grid grid-cols-2 gap-6">

<div>
<label class="block mb-1">Product Name *</label>

<input
type="text"
name="name"
required
class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm">
</div>

<div>
<label class="block mb-1">SKU *</label>

<input
type="text"
name="sku"
required
class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm">

</div>

</div>



<div class="grid grid-cols-3 gap-6">

<div>

<label class="block mb-1">Collection *</label>

<select name="collection_id"
class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm">

@foreach($collections as $collection)

<option value="{{ $collection->id }}">
{{ $collection->name }}
</option>

@endforeach

</select>

</div>


<div>

<label class="block mb-1">Category *</label>

<select name="category_id"
class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm">

@foreach($categories as $category)

<option value="{{ $category->id }}">
{{ $category->name }}
</option>

@endforeach

</select>

</div>


<div>

<label class="block mb-1">Status</label>

<select name="status"
class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm">

<option value="active">Active</option>
<option value="draft">Draft</option>
<option value="archived">Archived</option>

</select>

</div>

</div>

</div>



{{-- ================= JEWELRY ATTRIBUTES ================= --}}
<div class="p-6 border rounded-xl space-y-6">

<h3 class="font-semibold text-gray-700">
Jewelry Attributes
</h3>

<div class="grid grid-cols-4 gap-6">

<div>

<label>Metal Type</label>

<select name="metal"
class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm">

<option value="Gold">Gold</option>
<option value="Silver">Silver</option>
<option value="Platinum">Platinum</option>
<option value="Rose Gold">Rose Gold</option>

</select>

</div>


<div>

<label>Purity</label>

<select name="purity"
class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm">

<option>24K</option>
<option>22K</option>
<option>18K</option>
<option>14K</option>

</select>

</div>


<div>

<label>Weight (grams)</label>

<input
type="number"
step="0.01"
name="weight"
class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm">

</div>


<div>

<label>Price</label>

<input
type="number"
step="0.01"
name="price"
class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm">

</div>

</div>

</div>



{{-- ================= DESCRIPTION ================= --}}
<div class="p-6 border rounded-xl space-y-4">

<h3 class="font-semibold text-gray-700">
Description
</h3>

<textarea
name="description"
rows="4"
class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm"></textarea>

</div>



{{-- ================= SEO ================= --}}
<div class="p-6 border rounded-xl space-y-4">

<h3 class="font-semibold text-gray-700">
SEO Meta Data
</h3>

<input
name="seo_title"
placeholder="SEO Title"
class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm">


<textarea
name="seo_description"
rows="3"
placeholder="SEO Description"
class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm"></textarea>


<input
name="seo_keywords"
placeholder="Keywords"
class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm">

</div>



{{-- SUBMIT --}}
<div class="pt-4">

<button
type="submit"
class="bg-gray-900 hover:bg-gray-800 text-white px-8 py-3 rounded-md shadow">

Save Product

</button>

</div>


</form>

</div>
</div>

@endsection