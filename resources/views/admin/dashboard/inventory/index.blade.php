@extends('admin.layouts.app')

@section('title','Inventory Management')

@section('content')

<div class="p-6 bg-gray-100 min-h-screen">

<div class="bg-white rounded-xl shadow-sm border p-6">

{{-- HEADER --}}
<div class="flex justify-between items-center mb-6">

<h2 class="text-xl font-semibold text-gray-800">
Inventory Management
</h2>

</div>

{{-- FILTER FORM --}}
<form method="GET" class="grid grid-cols-5 gap-4 mb-6">

<input type="text" name="search" value="{{ request('search') }}"
placeholder="Search SKU or Product..."
class="border rounded-md px-3 py-2 text-sm">

<select name="category" class="border rounded-md px-3 py-2 text-sm">
<option value="">All Categories</option>
@foreach($categories as $cat)
<option value="{{ $cat->id }}" {{ request('category')==$cat->id?'selected':'' }}>
{{ $cat->name }}
</option>
@endforeach
</select>

<select name="metal" class="border rounded-md px-3 py-2 text-sm">
<option value="">All Metals</option>
<option value="Gold">Gold</option>
<option value="Silver">Silver</option>
<option value="Platinum">Platinum</option>
</select>

<select name="purity" class="border rounded-md px-3 py-2 text-sm">
<option value="">All Purity</option>
<option value="18K">18K</option>
<option value="22K">22K</option>
<option value="24K">24K</option>
</select>

<select name="stock_status" class="border rounded-md px-3 py-2 text-sm">
<option value="">All Stock</option>
<option value="in_stock">In Stock</option>
<option value="low_stock">Low Stock</option>
<option value="out_stock">Out of Stock</option>
</select>

<button class="bg-blue-600 text-white rounded-md px-4">
Filter
</button>

</form>

{{-- TABLE --}}
<div class="overflow-x-auto border rounded-lg">

<table class="min-w-full text-sm">

<thead class="bg-gray-100 text-xs uppercase text-gray-600">
<tr>
<th class="px-4 py-3">#</th>
<th class="px-4 py-3">SKU</th>
<th class="px-4 py-3">Product</th>
<th class="px-4 py-3">Category</th>
<th class="px-4 py-3">Metal</th>
<th class="px-4 py-3">Purity</th>
<th class="px-4 py-3">Weight</th>
<th class="px-4 py-3">Stock</th>
<th class="px-4 py-3">Price</th>
<th class="px-4 py-3">Status</th>
</tr>
</thead>

<tbody>

@forelse($products as $product)

@php
$stock = $product->stock;

if($stock == 0){
$statusClass = 'bg-red-100 text-red-700';
$statusText = 'Out of Stock';
}
elseif($stock <= 2){
$statusClass = 'bg-yellow-100 text-yellow-700';
$statusText = 'Low Stock';
}
else{
$statusClass = 'bg-green-100 text-green-700';
$statusText = 'In Stock';
}
@endphp

<tr class="border-t">

<td class="px-4 py-3">
{{ $loop->iteration + ($products->currentPage()-1)*$products->perPage() }}
</td>

<td class="px-4 py-3">{{ $product->sku }}</td>

<td class="px-4 py-3">
<div class="flex items-center gap-3">

<img src="{{ asset('storage/'.$product->thumbnail) }}"
class="w-20 h-20 rounded-lg object-cover border">

<div class="font-medium">
{{ $product->name }}
</div>

</div>
</td>

<td class="px-4 py-3">
{{ $product->category->name ?? '-' }}
</td>

<td class="px-4 py-3">{{ $product->metal }}</td>

<td class="px-4 py-3">{{ $product->purity }}</td>

<td class="px-4 py-3">{{ $product->weight }} g</td>

<td class="px-4 py-3 font-medium">{{ $product->stock }}</td>

<td class="px-4 py-3 font-medium">
₹ {{ number_format($product->price) }}
</td>

<td class="px-4 py-3">
<span class="px-3 py-1 text-xs rounded-full {{ $statusClass }}">
{{ $statusText }}
</span>
</td>

</tr>

@empty

<tr>
<td colspan="10" class="text-center py-6 text-gray-500">
No Inventory Found
</td>
</tr>

@endforelse

</tbody>

</table>

</div>

{{-- PAGINATION --}}
<div class="mt-6">
{{ $products->withQueryString()->links() }}
</div>

</div>

</div>

@endsection