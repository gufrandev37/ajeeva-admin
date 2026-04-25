@extends('admin.layouts.app')

@section('title','Edit Product')

@section('content')

<div class="flex-1 overflow-y-auto p-6 bg-gray-100 min-h-screen">

<div class="bg-white rounded-xl shadow-sm border border-gray-200 p-8">

{{-- HEADER --}}
<div class="flex justify-between items-center mb-8">

<h2 class="text-xl font-semibold text-gray-800">
Edit Jewelry Product
</h2>

</div>


<form method="POST"
action="{{ route('admin.products.update',$product->id) }}"
enctype="multipart/form-data"
class="space-y-10">

@csrf
@method('PUT')



{{-- ================= MEDIA ================= --}}
<div class="p-6 border rounded-xl space-y-4">

<h3 class="font-semibold text-gray-700">
Product Media
</h3>

@if($product->thumbnail)

<img
src="{{ asset('storage/'.$product->thumbnail) }}"
class="w-32 rounded-lg border mb-4">

@endif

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
value="{{ old('name',$product->name) }}"
class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm">

</div>


<div>

<label class="block mb-1">SKU *</label>

<input
type="text"
name="sku"
value="{{ old('sku',$product->sku) }}"
class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm">

</div>

</div>



<div class="grid grid-cols-3 gap-6">

<div>

<label class="block mb-1">Collection</label>

<select name="collection_id"
class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm">

@foreach($collections as $collection)

<option
value="{{ $collection->id }}"
{{ $product->collection_id == $collection->id ? 'selected':'' }}>

{{ $collection->name }}

</option>

@endforeach

</select>

</div>



<div>

<label class="block mb-1">Category</label>

<select name="category_id"
class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm">

@foreach($categories as $category)

<option
value="{{ $category->id }}"
{{ $product->category_id == $category->id ? 'selected':'' }}>

{{ $category->name }}

</option>

@endforeach

</select>

</div>



<div>

<label class="block mb-1">Status</label>

<select name="status"
class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm">

<option value="active"
{{ $product->status=='active'?'selected':'' }}>
Active
</option>

<option value="draft"
{{ $product->status=='draft'?'selected':'' }}>
Draft
</option>

<option value="archived"
{{ $product->status=='archived'?'selected':'' }}>
Archived
</option>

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

<input
name="metal"
value="{{ old('metal',$product->metal) }}"
placeholder="Metal"
class="border rounded-md p-2">


<input
name="purity"
value="{{ old('purity',$product->purity) }}"
placeholder="Purity"
class="border rounded-md p-2">


<input
name="weight"
value="{{ old('weight',$product->weight) }}"
placeholder="Weight"
class="border rounded-md p-2">


<input
name="price"
value="{{ old('price',$product->price) }}"
placeholder="Price"
class="border rounded-md p-2">

</div>

</div>



{{-- SUBMIT --}}
<div class="pt-4">

<button
type="submit"
class="bg-gray-900 hover:bg-gray-800 text-white px-8 py-3 rounded-md shadow">

Update Product

</button>

</div>


</form>

</div>

</div>

@endsection