@extends('admin.layouts.app')

@section('title','Product Catalog')

@section('content')

<div class="flex-1 overflow-y-auto p-6 bg-gray-100 min-h-screen">

<div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">

{{-- ================= HEADER ================= --}}
<div class="flex justify-between items-center mb-6">

<h2 class="text-xl font-semibold text-gray-800">
Product Catalog
</h2>

<a href="{{ route('admin.products.create') }}"
class="bg-red-500 hover:bg-red-600 text-white px-5 py-2 rounded-md text-sm shadow">
+ Add New Product
</a>

</div>

{{-- ================= FILTERS ================= --}}
<form method="GET" class="grid grid-cols-6 gap-4 mb-6">

<input
name="search"
value="{{ request('search') }}"
placeholder="Search by name, product ID, or SKU..."
class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm">

<select name="collection"
class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm">

<option value="">All Collections</option>

@foreach($collections as $collection)

<option value="{{ $collection->id }}"
{{ request('collection')==$collection->id ? 'selected':'' }}>

{{ $collection->name }}

</option>

@endforeach

</select>



<select name="category"
class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm">

<option value="">All Categories</option>

@foreach($categories as $category)

<option value="{{ $category->id }}"
{{ request('category')==$category->id ? 'selected':'' }}>

{{ $category->name }}

</option>

@endforeach

</select>



{{-- METAL --}}
<select name="metal"
class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm">

<option value="">All Metals</option>

@foreach($metals as $metal)

<option value="{{ $metal }}"
{{ request('metal')==$metal ? 'selected':'' }}>

{{ $metal }}

</option>

@endforeach

</select>



{{-- PURITY --}}
<select name="purity"
class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm">

<option value="">All Purity</option>

@foreach($purities as $purity)

<option value="{{ $purity }}"
{{ request('purity')==$purity ? 'selected':'' }}>

{{ $purity }}

</option>

@endforeach

</select>



{{-- SIZE --}}
<select name="size"
class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm">

<option value="">All Sizes</option>

@foreach($sizes as $size)

<option value="{{ $size }}"
{{ request('size')==$size ? 'selected':'' }}>

{{ $size }}

</option>

@endforeach

</select>



<button
class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md text-sm">

Filter

</button>

<a href="{{ route('admin.products.index') }}"
class="bg-gray-300 px-4 py-2 rounded-md text-sm text-center">

Reset

</a>

</form>



{{-- ================= TABLE ================= --}}
<div class="overflow-x-auto rounded-lg border border-gray-200">

<table class="min-w-full text-sm">

<thead class="bg-gray-100 text-xs uppercase text-gray-600">

<tr>

<th class="px-4 py-3 text-left">Sr</th>
<th class="px-4 py-3 text-left">Product ID</th>
<th class="px-4 py-3 text-left">Product</th>
<th class="px-4 py-3 text-left">Collection</th>
<th class="px-4 py-3 text-left">Category</th>
<th class="px-4 py-3 text-left">Metal</th>
<th class="px-4 py-3 text-left">Purity</th>
<th class="px-4 py-3 text-left">Weight</th>
<th class="px-4 py-3 text-left">Price</th>
<th class="px-4 py-3 text-left">Status</th>
<th class="px-4 py-3 text-left">Action</th>

</tr>

</thead>



<tbody class="bg-white divide-y">

@forelse($products as $product)

<tr class="hover:bg-gray-50">

<td class="px-4 py-3">
{{ $products->firstItem() + $loop->index }}
</td>


<td class="px-4 py-3">
{{ $product->product_id }}
</td>



<td class="px-4 py-3">

<div class="flex items-center gap-3">

@if($product->thumbnail)

<img
src="{{ asset('storage/'.$product->thumbnail) }}"
class="w-20 h-20 rounded-lg object-cover border border-gray-200">

@endif

<div>

<div class="text-sm font-medium">
{{ $product->name }}
</div>

<div class="text-xs text-gray-500">
SKU: {{ $product->sku }}
</div>

</div>

</div>

</td>



<td class="px-4 py-3">
{{ $product->collection->name ?? '-' }}
</td>


<td class="px-4 py-3">
{{ $product->category->name ?? '-' }}
</td>


<td class="px-4 py-3">
{{ $product->metal }}
</td>


<td class="px-4 py-3">
{{ $product->purity }}
</td>


<td class="px-4 py-3">
{{ $product->weight }} g
</td>


<td class="px-4 py-3">
₹ {{ number_format($product->price,2) }}
</td>



<td class="px-4 py-3">

<span class="px-3 py-1 text-xs rounded-full

@if($product->status=='active') bg-green-100 text-green-700
@elseif($product->status=='draft') bg-yellow-100 text-yellow-700
@else bg-gray-200 text-gray-700
@endif

">

{{ ucfirst($product->status) }}

</span>

</td>



{{-- ACTION --}}
<td class="px-4 py-3 relative">

<div class="relative inline-block text-left">

<button onclick="toggleMenu({{ $product->id }})"
class="text-gray-500 hover:text-gray-700 text-lg">
⋮
</button>

<div id="menu-{{ $product->id }}"
class="hidden absolute right-0 mt-2 w-36 bg-white border rounded-md shadow-lg z-50">

<a href="{{ route('admin.products.show',$product->id) }}"
class="block px-4 py-2 text-sm hover:bg-gray-100">
👁 View
</a>

<a href="{{ route('admin.products.edit',$product->id) }}"
class="block px-4 py-2 text-sm hover:bg-gray-100">
✏ Edit
</a>

<form
action="{{ route('admin.products.destroy',$product->id) }}"
method="POST">

@csrf
@method('DELETE')

<button
onclick="return confirm('Delete this product?')"
class="block w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-gray-100">

🗑 Delete

</button>

</form>

</div>

</div>

</td>

</tr>

@empty

<tr>

<td colspan="11"
class="text-center py-6 text-gray-500">

No Products Found

</td>

</tr>

@endforelse

</tbody>

</table>

</div>



{{-- ================= PAGINATION ================= --}}
<div class="mt-6">

{{ $products->links() }}

</div>

</div>

</div>



{{-- ACTION MENU SCRIPT --}}
<script>

function toggleMenu(id){

let menu=document.getElementById('menu-'+id);

menu.classList.toggle('hidden');

}

</script>


@endsection