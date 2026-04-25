@extends('admin.layouts.app')

@section('title','Customers')

@section('content')

<div class="flex-1 overflow-y-auto p-6 bg-[#f7f3f2]">

{{-- =========================
        FILTER CARD
========================= --}}

<div class="bg-white rounded-xl shadow-sm border border-gray-200 border border-red-100 rounded-xl p-6 mb-8">

<h2 class="text-lg font-semibold text-gray-700 mb-6">
Filter
</h2>

<form method="GET" action="">

<div class="grid grid-cols-3 gap-6">

{{-- Customer ID --}}
<div>
<label class="text-sm text-gray-600">Customer ID</label>
<input class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:border-[#86b7fe] focus:ring-2 focus:ring-[#0d6efd40]" type="text"
name="customer_id"
placeholder="Enter Customer ID"
class="w-full border rounded-lg px-4 py-2 mt-1 focus:outline-none focus:ring-2 focus:ring-red-200">
</div>

{{-- Name --}}
<div>
<label class="text-sm text-gray-600">Name</label>
<input class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:border-[#86b7fe] focus:ring-2 focus:ring-[#0d6efd40]" type="text"
name="name"
placeholder="Enter Name"
class="w-full border rounded-lg px-4 py-2 mt-1 focus:outline-none focus:ring-2 focus:ring-red-200">
</div>

{{-- Email --}}
<div>
<label class="text-sm text-gray-600">Email</label>
<input class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:border-[#86b7fe] focus:ring-2 focus:ring-[#0d6efd40]" type="text"
name="email"
placeholder="Enter email"
class="w-full border rounded-lg px-4 py-2 mt-1 focus:outline-none focus:ring-2 focus:ring-red-200">
</div>

{{-- Phone --}}
<div>
<label class="text-sm text-gray-600">Phone</label>
<input class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:border-[#86b7fe] focus:ring-2 focus:ring-[#0d6efd40]" type="text"
name="phone"
placeholder="Enter Phone Number"
class="w-full border rounded-lg px-4 py-2 mt-1 focus:outline-none focus:ring-2 focus:ring-red-200">
</div>

{{-- Sign Up From --}}
<div>
<label class="text-sm text-gray-600">Sign Up From</label>
<input class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:border-[#86b7fe] focus:ring-2 focus:ring-[#0d6efd40]" type="date"
name="from"
class="w-full border rounded-lg px-4 py-2 mt-1 focus:outline-none focus:ring-2 focus:ring-red-200">
</div>

{{-- Sign Up To --}}
<div>
<label class="text-sm text-gray-600">Sign Up To</label>
<input class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:border-[#86b7fe] focus:ring-2 focus:ring-[#0d6efd40]" type="date"
name="to"
class="w-full border rounded-lg px-4 py-2 mt-1 focus:outline-none focus:ring-2 focus:ring-red-200">
</div>

{{-- State --}}
<div>
<label class="text-sm text-gray-600">State</label>

<select class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:border-[#86b7fe] focus:ring-2 focus:ring-[#0d6efd40]" name="state"
class="w-full border rounded-lg px-4 py-2 mt-1">

<option>Another State</option>

{{-- Dynamic --}}
{{--
@foreach($states as $state)
<option value="{{ $state->id }}">{{ $state->name }}</option>
@endforeach
--}}

</select>
</div>

{{-- City --}}
<div>
<label class="text-sm text-gray-600">City</label>

<select class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:border-[#86b7fe] focus:ring-2 focus:ring-[#0d6efd40]" name="city"
class="w-full border rounded-lg px-4 py-2 mt-1">

<option>Metro City</option>

{{-- Dynamic --}}
{{--
@foreach($cities as $city)
<option value="{{ $city->id }}">{{ $city->name }}</option>
@endforeach
--}}

</select>
</div>

{{-- Pincode --}}
<div>
<label class="text-sm text-gray-600">Pincode</label>
<input class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:border-[#86b7fe] focus:ring-2 focus:ring-[#0d6efd40]" type="text"
name="pincode"
placeholder="Enter Pincode"
class="w-full border rounded-lg px-4 py-2 mt-1">
</div>

</div>

<div class="flex justify-end mt-6 gap-3">

<button class="px-4 py-2 rounded-md text-sm font-medium transition shadow-sm" type="reset"
class="px-5 py-2 rounded-lg bg-gray-200 text-gray-700">
Reset
</button>

<button class="px-4 py-2 rounded-md text-sm font-medium transition shadow-sm" type="submit"
class="px-5 py-2 rounded-lg bg-yellow-500 text-white">
Apply Filter
</button>

</div>

</form>

</div>

{{-- =========================
      CUSTOMER TABLE
========================= --}}

<div class="bg-white rounded-xl shadow-sm border border-gray-200 border border-red-100 rounded-xl p-6">

<h2 class="text-lg font-semibold text-gray-700 mb-6">
Customer Profiles
</h2>

<div class="overflow-x-auto">

<table class="min-w-full text-sm" class="w-full text-sm">

<th class="px-4 py-3 text-left font-semibold"ead class="bg-gray-100 text-xs uppercase text-gray-600" class="border-b text-gray-600">

<tr class="hover:bg-gray-50 transition">

<th class="px-4 py-3 text-left font-semibold" class="py-3 text-left">SR NO.</th>
<th class="px-4 py-3 text-left font-semibold" class="py-3 text-left">CUSTOMER ID</th>
<th class="px-4 py-3 text-left font-semibold" class="py-3 text-left">CUSTOMER NAME</th>
<th class="px-4 py-3 text-left font-semibold" class="py-3 text-left">PHONE</th>
<th class="px-4 py-3 text-left font-semibold" class="py-3 text-left">REGISTRATION DATE</th>
<th class="px-4 py-3 text-left font-semibold" class="py-3 text-left">TOTAL ORDERS</th>
<th class="px-4 py-3 text-left font-semibold" class="py-3 text-left">STATUS</th>
<th class="px-4 py-3 text-left font-semibold" class="py-3 text-left">ACTION</th>

</tr>

</thead>

<tbody class="divide-y">

{{-- =========================
        STATIC DATA
========================= --}}

@php
$customers = [

['id'=>1,'cid'=>'CUST-ECB0','name'=>'Vishesha Sanadhya','phone'=>'8651777446','date'=>'2025-09-08','orders'=>0],
['id'=>2,'cid'=>'CUST-3F45','name'=>'Sunny','phone'=>'9910580488','date'=>'2025-09-11','orders'=>0],
['id'=>3,'cid'=>'CUST-622A','name'=>'Mohit','phone'=>'966737130','date'=>'2025-09-29','orders'=>0],
['id'=>4,'cid'=>'CUST-B208','name'=>'Mohit Kumar','phone'=>'96673713','date'=>'2025-10-04','orders'=>0],
['id'=>5,'cid'=>'CUST-5583','name'=>'Vishesha Sanadhya','phone'=>'8941003522','date'=>'2025-10-31','orders'=>0],

];
@endphp

@foreach($customers as $customer)

<tr class="hover:bg-gray-50 transition" class="hover:">

<td class="px-4 py-3" class="py-4">{{ $customer['id'] }}</td>

<td class="px-4 py-3" class="py-4 font-medium">
{{ $customer['cid'] }}
</td>

<td class="px-4 py-3" class="py-4 flex items-center gap-3">

<div class="w-9 h-9 rounded-full bg-blue-200 flex items-center justify-center font-semibold">

{{ strtoupper(substr($customer['name'],0,1)) }}

</div>

{{ $customer['name'] }}

</td>

<td class="px-4 py-3" class="py-4">
{{ $customer['phone'] }}
</td>

<td class="px-4 py-3" class="py-4">
{{ $customer['date'] }}
</td>

<td class="px-4 py-3" class="py-4">
{{ $customer['orders'] }}
</td>

<td class="px-4 py-3" class="py-4">

<label class="relative inline-flex items-center cursor-pointer">

<input class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:border-[#86b7fe] focus:ring-2 focus:ring-[#0d6efd40]" type="checkbox" class="sr-only peer" checked>

<div class="w-11 h-6 bg-gray-200 rounded-full peer peer-checked:bg-green-500"></div>

</label>

</td>

<td class="px-4 py-3" class="py-4 relative">

<button class="px-4 py-2 rounded-md text-sm font-medium transition shadow-sm" onclick="toggleMenu({{ $customer['id'] }})">
⋯
</button>

<div id="menu-{{ $customer['id'] }}"
class="hidden absolute right-0 mt-2 w-40 bg-white border rounded-lg shadow-lg z-20">

<a href="#" class="flex items-center gap-2 px-4 py-2 hover:bg-gray-100">
👁 View
</a>

<a href="#" class="flex items-center gap-2 px-4 py-2 hover:bg-gray-100">
➕ Add Points
</a>

<a href="#" class="flex items-center gap-2 px-4 py-2 hover:bg-gray-100">
✏ Edit
</a>

<a href="#" class="flex items-center gap-2 px-4 py-2 text-red-600 hover:bg-gray-100">
🗑 Delete
</a>

</div>

</td>

</tr>

@endforeach

{{-- =========================
      FUTURE DYNAMIC CODE
========================= --}}

{{--
@foreach($customers as $customer)

<tr class="hover:bg-gray-50 transition">

<td class="px-4 py-3">{{ $loop->iteration }}</td>
<td class="px-4 py-3">{{ $customer->customer_id }}</td>
<td class="px-4 py-3">{{ $customer->name }}</td>
<td class="px-4 py-3">{{ $customer->phone }}</td>
<td class="px-4 py-3">{{ $customer->created_at->format('Y-m-d') }}</td>
<td class="px-4 py-3">{{ $customer->orders_count }}</td>

</tr>

@endforeach
--}}

</tbody>

</table>

</div>

{{-- =========================
        PAGINATION
========================= --}}

<div class="flex justify-end mt-6 gap-2">

<button class="px-4 py-2 rounded-md text-sm font-medium transition shadow-sm" class="px-4 py-2 bg-gray-200 rounded-lg text-gray-500">
Previous
</button>

<button class="px-4 py-2 rounded-md text-sm font-medium transition shadow-sm" class="px-4 py-2 bg-yellow-400 rounded-lg">
1
</button>

<button class="px-4 py-2 rounded-md text-sm font-medium transition shadow-sm" class="px-4 py-2 bg-gray-200 rounded-lg">
2
</button>

<button class="px-4 py-2 rounded-md text-sm font-medium transition shadow-sm" class="px-4 py-2 bg-gray-200 rounded-lg">
3
</button>

</div>

{{-- Dynamic Pagination --}}
{{--
{{ $customers->links() }}
--}}

</div>

</div>

<script>

function toggleMenu(id){

document.getElementById('menu-'+id).classList.toggle('hidden');

}

</script>

@endsection