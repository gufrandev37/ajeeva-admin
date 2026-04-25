@extends('admin.layouts.app')

@section('title','Loyalty Dashboard')

@section('content')

<div class="p-6 bg-gray-100 min-h-screen">

<div class="bg-white rounded-xl shadow-sm border p-6">

<h2 class="text-xl font-semibold mb-6">
Loyalty Dashboard
</h2>

<div class="overflow-x-auto border rounded-lg">

<table class="min-w-full text-sm">

<thead class="bg-gray-100 text-xs uppercase text-gray-600">
<tr>
<th class="px-4 py-3">SR NO.</th>
<th class="px-4 py-3">CUSTOMER ID</th>
<th class="px-4 py-3">CUSTOMER NAME</th>
<th class="px-4 py-3">PHONE</th>
<th class="px-4 py-3">REGISTRATION</th>
<th class="px-4 py-3">TOTAL ORDERS</th>
<th class="px-4 py-3">LAST ACTIVE</th>
<th class="px-4 py-3">WALLET POINTS</th>
<th class="px-4 py-3">ACTION</th>
</tr>
</thead>

<tbody>

@forelse($customers as $customer)

<tr class="border-t hover:bg-gray-50">

<td class="px-4 py-3">
{{ $loop->iteration + ($customers->currentPage()-1)*$customers->perPage() }}
</td>

<td class="px-4 py-3 font-medium">
{{ $customer->customer_code }}
</td>

<td class="px-4 py-3">
<div class="flex items-center gap-3">

<div class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center">
{{ $customer->initial }}
</div>

{{ $customer->name }}

</div>
</td>

<td class="px-4 py-3">
{{ $customer->phone ?? '-' }}
</td>

<td class="px-4 py-3">
{{ $customer->created_at ? $customer->created_at->format('d M Y') : '-' }}
</td>

<td class="px-4 py-3 font-semibold">
{{ $customer->orders_count }}
</td>

<td class="px-4 py-3">
{{ $customer->orders_max_created_at 
    ? \Carbon\Carbon::parse($customer->orders_max_created_at)->diffForHumans() 
    : '-' }}
</td>

<td class="px-4 py-3 font-bold text-blue-600">
{{ $customer->loyalty->points ?? 0 }}
</td>

<td class="px-4 py-3">
<button class="text-gray-500 hover:text-gray-700">⋮</button>
</td>

</tr>

@empty

<tr>
<td colspan="9" class="text-center py-6 text-gray-500">
No customers found.
</td>
</tr>

@endforelse

</tbody>

</table>

</div>

<div class="mt-6">
{{ $customers->links() }}
</div>

</div>

</div>

@endsection