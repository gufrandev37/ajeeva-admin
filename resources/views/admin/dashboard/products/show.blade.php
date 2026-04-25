@extends('admin.layouts.app')

@section('title','Product Details')

@section('content')

<div class="p-6 bg-gray-100 min-h-screen">

<div class="max-w-5xl mx-auto bg-white border rounded-xl shadow-sm p-8">

<div class="flex justify-between items-center mb-6">

<h2 class="text-xl font-semibold">
Product Details
</h2>

<a href="{{ route('admin.products.index') }}"
class="px-4 py-2 bg-gray-200 hover:bg-gray-300 text-sm rounded-md">

Close

</a>

</div>

<div class="grid grid-cols-2 gap-8">

<div>

@if($product->thumbnail)

<img
src="{{ asset('storage/'.$product->thumbnail) }}"
class="w-72 rounded-lg border">

@endif

</div>


<div class="space-y-3">

<p><b>Product ID:</b> {{ $product->product_id }}</p>

<p><b>Name:</b> {{ $product->name }}</p>

<p><b>SKU:</b> {{ $product->sku }}</p>

<p><b>Collection:</b> {{ $product->collection->name ?? '-' }}</p>

<p><b>Category:</b> {{ $product->category->name ?? '-' }}</p>

<p><b>Metal:</b> {{ $product->metal }}</p>

<p><b>Purity:</b> {{ $product->purity }}</p>

<p><b>Weight:</b> {{ $product->weight }} g</p>

<p><b>Price:</b> ₹ {{ number_format($product->price,2) }}</p>

<p><b>Status:</b> {{ ucfirst($product->status) }}</p>

</div>

</div>

</div>

</div>

@endsection