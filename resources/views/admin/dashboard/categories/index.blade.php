@extends('admin.layouts.app')

@section('title','Product Categories')

@section('content')

<div class="p-6 bg-gray-100 min-h-screen">

<div class="bg-white rounded-xl shadow-md border border-gray-200 p-6">

{{-- HEADER --}}

<div class="flex justify-between items-center mb-6">
  <h2 class="text-xl font-semibold">Product Categories</h2>

<a href="{{ route('admin.categories.create') }}"
  class="bg-red-500 text-white px-4 py-2 rounded-md hover:bg-red-600">
+ Add Category </a>

</div>

{{-- FILTER --}}

<form method="GET" class="flex gap-4 mb-6">
  <input
    name="search"
    value="{{ request('search') }}"
    placeholder="Search category..."
    class="border rounded-md px-3 py-2 text-sm w-64">

  <select name="collection" class="border rounded-md px-3 py-2 text-sm">
    <option value="">All Collections</option>

```
@foreach($collections as $c)
  <option value="{{ $c->id }}"
    @if(request('collection')==$c->id) selected @endif>
    {{ $c->name }}
  </option>
@endforeach
```

  </select>

  <button class="bg-blue-500 text-white px-4 rounded-md hover:bg-blue-600">
    Filter
  </button>
</form>

{{-- TABLE --}}

<div class="overflow-x-auto">

<table class="min-w-full text-sm">

<thead class="bg-gray-100 text-xs uppercase">
<tr>
<th class="px-4 py-3">#</th>
<th class="px-4 py-3">Category ID</th>
<th class="px-4 py-3">Category</th>
<th class="px-4 py-3">Collection</th>
<th class="px-4 py-3">Products</th>
<th class="px-4 py-3">Status</th>
<th class="px-4 py-3 text-right">Action</th>
</tr>
</thead>

<tbody>

@foreach($categories as $cat)

<tr class="border-t">

<td class="px-4 py-3">
{{ $loop->iteration }}
</td>

<td class="px-4 py-3 font-mono">
{{ $cat->category_id }}
</td>

<td class="px-4 py-3">
<div class="flex items-center gap-3">

<img
src="{{ $cat->thumbnail ? asset('storage/'.$cat->thumbnail) : 'https://via.placeholder.com/40' }}"
class="w-20 h-20 rounded-md object-cover">

<div class="font-medium">
{{ $cat->name }}
</div>

</div>
</td>

<td class="px-4 py-3">
{{ $cat->collection->name ?? '-' }}
</td>

<td class="px-4 py-3">
{{ $cat->products_count }}
</td>

<td class="px-4 py-3">

@if($cat->status=='active') <span class="px-3 py-1 text-xs bg-green-100 text-green-700 rounded-full">
Active </span>
@else <span class="px-3 py-1 text-xs bg-yellow-100 text-yellow-700 rounded-full">
Draft </span>
@endif

</td>

{{-- ACTION --}}

<td class="px-4 py-3 text-right relative" x-data="{open:false}">

<button
@click="open=!open"
class="w-8 h-8 flex items-center justify-center rounded-full hover:bg-gray-100">

⋮

</button>

<div
x-show="open"
@click.outside="open=false"
x-cloak
class="absolute right-0 mt-2 w-40 bg-white border rounded-lg shadow-lg z-50">

<button
onclick="viewCategory({{ $cat->id }})"
class="block w-full text-left px-4 py-2 hover:bg-gray-100">
👁 View </button>

<button
onclick="editCategory({{ $cat->id }})"
class="block w-full text-left px-4 py-2 hover:bg-gray-100">
✏ Edit </button>

<form
method="POST"
action="{{ route('admin.categories.destroy',$cat->id) }}"
onsubmit="return confirmDelete()">

@csrf
@method('DELETE')

<button
class="w-full text-left px-4 py-2 text-red-600 hover:bg-gray-100">
🗑 Delete </button>

</form>

</div>

</td>

</tr>

@endforeach

</tbody>

</table>

</div>

{{-- PAGINATION --}}

<div class="mt-6">
{{ $categories->links() }}
</div>

</div>

</div>

{{-- VIEW MODAL --}}

<div id="viewModal"
class="fixed inset-0 hidden items-center justify-center bg-black/50 z-50">

<div class="bg-white p-6 rounded-xl w-[700px] max-h-[80vh] overflow-y-auto">

<h3 class="text-lg font-semibold mb-4">
Category Details
</h3>

<div id="viewData"></div>
<button onclick="closeView()"
class="mt-6 bg-gray-200 px-4 py-2 rounded hover:bg-gray-300">
Close </button>

</div>

</div>

{{-- EDIT MODAL --}}

<div id="editModal"
class="fixed inset-0 hidden items-center justify-center bg-black/50 z-50">

<div class="bg-white p-6 rounded-xl w-[700px] max-h-[80vh] overflow-y-auto">

<h3 class="text-lg font-semibold mb-4">
Edit Category
</h3>

<form id="editForm"
method="POST"
enctype="multipart/form-data">

@csrf
@method('PUT')

<div class="grid grid-cols-2 gap-4">

<div>
<label class="text-sm">Category Name</label>
<input id="editName" name="name"
class="border w-full px-3 py-2 rounded">
</div>

<div>
<label class="text-sm">Status</label>
<select id="editStatus"
name="status"
class="border w-full px-3 py-2 rounded">
<option value="active">Active</option>
<option value="draft">Draft</option>
</select>
</div>

<div>
<label class="text-sm">Display Order</label>
<input id="editOrder"
name="display_order"
type="number"
class="border w-full px-3 py-2 rounded">
</div>

<div>
<label class="text-sm">Layout</label>
<select id="editLayout"
name="layout"
class="border w-full px-3 py-2 rounded">
<option value="grid">Grid</option>
<option value="list">List</option>
</select>
</div>

</div>

{{-- IMAGES --}}

<div class="grid grid-cols-2 gap-6 mt-6">

<div>
<label class="text-sm">Thumbnail</label>
<img id="previewThumb"
class="w-24 h-24 rounded mb-2 object-cover">
<input type="file" name="thumbnail"
onchange="previewImage(this,'previewThumb')">
</div>

<div>
<label class="text-sm">Banner</label>
<img id="previewBanner"
class="w-full h-24 rounded mb-2 object-cover">
<input type="file" name="banner"
onchange="previewImage(this,'previewBanner')">
</div>

</div>

<div class="flex justify-end gap-3 mt-6">

<button type="button"
onclick="closeEdit()"
class="px-4 py-2 bg-gray-200 rounded">
Cancel </button>

<button
class="px-4 py-2 bg-blue-500 text-white rounded">
Update </button>

</div>

</form>

</div>

</div>

<script>

function viewCategory(id){

fetch('/admin/categories/'+id)
.then(res=>res.json())
.then(data=>{

document.getElementById('viewModal').classList.remove('hidden')
document.getElementById('viewModal').classList.add('flex')

document.getElementById('viewData').innerHTML = `

<div class="space-y-3">

<p><b>ID:</b> ${data.category_id}</p>
<p><b>Name:</b> ${data.name}</p>
<p><b>Collection:</b> ${data.collection ? data.collection.name : '-'}</p>
<p><b>Status:</b> ${data.status}</p>

<div class="grid grid-cols-2 gap-4 mt-4">

<div>
<p class="text-sm font-medium">Thumbnail</p>
<img src="/storage/${data.thumbnail}" class="rounded mt-1">
</div>

<div>
<p class="text-sm font-medium">Banner</p>
<img src="/storage/${data.banner}" class="rounded mt-1">
</div>

</div>

</div>

`

})

}


function closeView(){
document.getElementById('viewModal').classList.add('hidden')
}


function editCategory(id){

fetch('/admin/categories/'+id)
.then(res=>res.json())
.then(data=>{

document.getElementById('editModal').classList.remove('hidden')
document.getElementById('editModal').classList.add('flex')

document.getElementById('editName').value=data.name
document.getElementById('editStatus').value=data.status
document.getElementById('editOrder').value=data.display_order
document.getElementById('editLayout').value=data.layout

document.getElementById('previewThumb').src='/storage/'+data.thumbnail
document.getElementById('previewBanner').src='/storage/'+data.banner

document.getElementById('editForm').action='/admin/categories/'+id

})

}


function closeEdit(){
document.getElementById('editModal').classList.add('hidden')
}


function previewImage(input,target){
const file=input.files[0]
if(file){
document.getElementById(target).src=URL.createObjectURL(file)
}
}


function confirmDelete(){
return confirm("Delete this category?")
}

</script>

@endsection
