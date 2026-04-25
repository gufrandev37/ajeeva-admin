@extends('admin.layouts.app')

@section('title','Product Collections')

@section('content')

<style>
[x-cloak] { display:none !important; }
</style>

<div
x-data="{ open:false, selected:{} }"
@keydown.escape.window="open=false"
class="flex-1 overflow-y-auto p-6 bg-gray-100 min-h-screen"
>

<div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">

{{-- SUCCESS MESSAGE --}}
@if(session('success'))
<div class="mb-4 p-3 bg-green-100 text-green-700 rounded">
{{ session('success') }}
</div>
@endif


{{-- HEADER --}}
<div class="flex justify-between items-center mb-6">

<h1 class="text-xl font-semibold text-gray-800">
Product Collections
</h1>

<a href="{{ route('admin.collections.create') }}"
class="bg-red-500 hover:bg-red-600 text-white px-5 py-2 rounded-md text-sm shadow">
+ Add New Collection
</a>

</div>


<div class="overflow-x-auto rounded-lg border border-gray-200">

<table class="min-w-full text-sm">

<thead class="bg-gray-100 text-xs uppercase text-gray-600">

<tr>
<th class="px-4 py-3 text-left">Sr</th>
<th class="px-4 py-3 text-left">Collection ID</th>
<th class="px-4 py-3 text-left">Collection</th>
<th class="px-4 py-3 text-left">Categories</th>
<th class="px-4 py-3 text-left">Products</th>
<th class="px-4 py-3 text-left">Created</th>
<th class="px-4 py-3 text-left">Status</th>
<th class="px-4 py-3 text-left">Action</th>
</tr>

</thead>

<tbody class="divide-y">

@forelse($collections as $collection)

<tr class="hover:bg-gray-50">

<td class="px-4 py-3">
{{ $loop->iteration }}
</td>

<td class="px-4 py-3 font-mono text-sm">
{{ $collection->collection_id }}
</td>

<td class="px-4 py-3">

<div class="flex items-center gap-3">

@if($collection->thumbnail)

<img
src="{{ asset('storage/'.$collection->thumbnail) }}"
class="w-20 h-20 rounded-md object-cover border"
onerror="this.src='/images/no-image.png'">

@endif

<div>

<div class="font-medium text-sm text-gray-800">
{{ $collection->name }}
</div>

<div class="text-xs text-gray-500">
Jewelry Collection
</div>

</div>

</div>

</td>

<td class="px-4 py-3">
{{ $collection->categories_count }}
</td>

<td class="px-4 py-3">
{{ $collection->products_count }}
</td>

<td class="px-4 py-3 text-gray-600">
{{ $collection->created_at->format('Y-m-d') }}
</td>

<td class="px-4 py-3">

<span class="px-3 py-1 text-xs rounded-full
{{ $collection->status == 'active'
? 'bg-green-100 text-green-700'
: 'bg-yellow-100 text-yellow-700' }}">
{{ ucfirst($collection->status) }}
</span>

</td>


<td class="px-4 py-3 relative" x-data="{ menu:false }">

<button
@click="menu=!menu"
class="w-8 h-8 flex items-center justify-center rounded-full hover:bg-gray-100">

<i class="bi bi-three-dots-vertical"></i>

</button>

<div
x-cloak
x-show="menu"
@click.outside="menu=false"
x-transition
class="absolute right-0 mt-2 w-44 bg-white border rounded-lg shadow-lg z-30">

<button
@click='
selected={
name:@json($collection->name),
id:@json($collection->collection_id),
status:@json(ucfirst($collection->status)),
thumbnail:@json($collection->thumbnail ? asset("storage/".$collection->thumbnail) : null),
banner:@json($collection->banner ? asset("storage/".$collection->banner) : null),
description:@json($collection->description),
meta_title:@json($collection->meta_title),
meta_keywords:@json($collection->meta_keywords),
meta_description:@json($collection->meta_description),
created:@json($collection->created_at->format("d M Y"))
};
menu=false;
open=true;
'
class="flex items-center gap-2 px-4 py-2 text-sm hover:bg-gray-100 w-full">

<i class="bi bi-eye"></i> View

</button>


<a
href="{{ route('admin.collections.edit',$collection->id) }}"
class="flex items-center gap-2 px-4 py-2 text-sm hover:bg-gray-100">

<i class="bi bi-pencil"></i> Edit

</a>


<form
method="POST"
action="{{ route('admin.collections.destroy',$collection->id) }}"
onsubmit="return confirm('Delete this collection?')">

@csrf
@method('DELETE')

<button
class="flex items-center gap-2 px-4 py-2 text-sm text-red-600 hover:bg-gray-100 w-full">

<i class="bi bi-trash"></i> Delete

</button>

</form>

</div>

</td>

</tr>

@empty

<tr>
<td colspan="8" class="text-center py-6 text-gray-500">
No Collections Found
</td>
</tr>

@endforelse

</tbody>

</table>

</div>



{{-- PAGINATION --}}
<div class="mt-6">
{{ $collections->links('pagination::bootstrap-5') }}
</div>

</div>



{{-- VIEW MODAL --}}

<div
x-cloak
x-show="open"
x-transition
class="fixed inset-0 flex items-center justify-center bg-black/40 backdrop-blur-sm z-[100]">

<div
@click.outside="open=false"
class="bg-white rounded-xl shadow-xl w-[850px] max-h-[90vh] overflow-y-auto p-6">

<div class="flex justify-between items-center mb-6 border-b pb-3">

<h2 class="text-lg font-semibold text-gray-800">
View Collection
</h2>

<button @click="open=false">
<i class="bi bi-x-lg"></i>
</button>

</div>


<div class="grid grid-cols-2 gap-6">

<div>
<label class="text-sm text-gray-500">Collection Name</label>
<div class="mt-1 p-2 border rounded bg-gray-50" x-text="selected.name"></div>
</div>

<div>
<label class="text-sm text-gray-500">Collection ID</label>
<div class="mt-1 p-2 border rounded bg-gray-50 font-mono" x-text="selected.id"></div>
</div>

<div>
<label class="text-sm text-gray-500">Status</label>
<div class="mt-1 p-2 border rounded bg-gray-50" x-text="selected.status"></div>
</div>

<div>
<label class="text-sm text-gray-500">Created Date</label>
<div class="mt-1 p-2 border rounded bg-gray-50" x-text="selected.created"></div>
</div>

</div>



<div class="grid grid-cols-2 gap-6 mt-6">

<template x-if="selected.thumbnail">
<img
:src="selected.thumbnail + '?v=' + Date.now()"
class="rounded-lg border w-full h-40 object-cover">
</template>

<template x-if="selected.banner">
<img
:src="selected.banner + '?v=' + Date.now()"
class="rounded-lg border w-full h-40 object-cover">
</template>

</div>



<div class="mt-6">

<label class="text-sm text-gray-500">Description</label>

<div
class="mt-1 p-3 border rounded bg-gray-50 min-h-[80px]"
x-text="selected.description">
</div>

</div>



<div class="mt-6 border-t pt-4">

<h3 class="text-sm font-semibold text-gray-700 mb-4">
SEO Details
</h3>

<div class="space-y-4">

<div>
<label class="text-sm text-gray-500">Meta Title</label>
<div class="mt-1 p-2 border rounded bg-gray-50" x-text="selected.meta_title"></div>
</div>

<div>
<label class="text-sm text-gray-500">Meta Keywords</label>
<div class="mt-1 p-2 border rounded bg-gray-50" x-text="selected.meta_keywords"></div>
</div>

<div>
<label class="text-sm text-gray-500">Meta Description</label>
<div class="mt-1 p-2 border rounded bg-gray-50" x-text="selected.meta_description"></div>
</div>

</div>

</div>


<div class="flex justify-end mt-6 border-t pt-4">

<button
@click="open=false"
class="px-5 py-2 bg-gray-200 hover:bg-gray-300 rounded-md text-sm">

Close

</button>

</div>

</div>

</div>

</div>
<script>
function previewImage(event,id){
    const reader = new FileReader();
    reader.onload = function(){
        document.getElementById(id).src = reader.result;
    }
    reader.readAsDataURL(event.target.files[0]);
}
</script>
@endsection