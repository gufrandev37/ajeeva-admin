@extends('admin.layouts.app')

@section('title','Orders')

@section('content')

<div class="flex-1 overflow-y-auto p-6 min-h-screen">

<div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">

{{-- HEADER --}}
<div class="flex items-center justify-between mb-6">

<h2 class="text-xl font-semibold text-gray-800">
Order List
</h2>

{{-- FILTER --}}
<form method="GET" class="flex gap-3">

<select name="status" onchange="this.form.submit()"
class="border px-3 py-2 rounded text-sm">

<option value="all">Order Status</option>
<option value="pending">Pending</option>
<option value="processing">Processing</option>
<option value="shipped">Shipped</option>
<option value="delivered">Delivered</option>
<option value="cancelled">Cancelled</option>

</select>

<select name="payment" onchange="this.form.submit()"
class="border px-3 py-2 rounded text-sm">

<option value="all">Payment</option>
<option value="pending">Pending</option>
<option value="paid">Paid</option>

</select>

</form>
</div>
{{-- TABLE --}}
<div class="overflow-x-auto">

<table class="min-w-full text-sm">

<thead class="bg-gray-100 text-xs uppercase text-gray-600">
<tr>
<th class="px-4 py-3 text-left">SR NO.</th>
<th class="px-4 py-3 text-left">ORDER ID</th>
<th class="px-4 py-3 text-left">CREATED AT</th>
<th class="px-4 py-3 text-left">CUSTOMER</th>
<th class="px-4 py-3 text-left">TOTAL</th>
<th class="px-4 py-3 text-left">ORDER STATUS</th>
<th class="px-4 py-3 text-left">DELIVERY TYPE</th>
<th class="px-4 py-3 text-left">PAYMENT METHOD</th>
<th class="px-4 py-3 text-left">PAYMENT STATUS</th>
<th class="px-4 py-3 text-right">ACTION</th>
</tr>
</thead>

<tbody>

@forelse($orders as $index => $order)

<tr class="border-b hover:bg-gray-50">

<td class="px-4 py-3">
{{ $orders->firstItem() + $index }}
</td>

<td class="px-4 py-3 font-medium">
{{ $order->order_number }}
</td>

<td class="px-4 py-3">
{{ \Carbon\Carbon::parse($order->created_at)->format('d M Y, h:i A') }}
</td>

<td class="px-4 py-3">
{{ $order->customer->name ?? 'N/A' }}
</td>

<td class="px-4 py-3">
₹ {{ number_format($order->total_amount, 2) }}
</td>

<td class="px-4 py-3">
<span class="px-3 py-1 text-xs rounded-full {{ $order->order_status_badge }}">
{{ strtoupper($order->order_status) }}
</span>
</td>

<td class="px-4 py-3">
{{ $order->delivery_label }}
</td>

<td class="px-4 py-3">
{{ strtoupper($order->payment_method) }}
</td>

<td class="px-4 py-3">
<span class="px-3 py-1 text-xs rounded-full {{ $order->payment_status_badge }}">
{{ strtoupper($order->payment_status) }}
</span>
</td>

<td class="px-4 py-3 text-right">
<button class="text-gray-500 hover:text-gray-800">
<i class="fa-solid fa-ellipsis-vertical"></i>
</button>
</td>

</tr>

@empty

<tr>
<td colspan="10" class="text-center py-6 text-gray-500">
No Orders Found
</td>
</tr>

@endforelse

</tbody>

</table>

</div>

{{-- PAGINATION --}}
<div class="mt-6">
{{ $orders->withQueryString()->links() }}
</div>

</div>

</div>

@endsection