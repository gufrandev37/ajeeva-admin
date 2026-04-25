@extends('admin.layouts.app')

@section('title','Payments')

@section('content')

<div class="flex-1 overflow-y-auto p-6">

{{-- HEADER --}}
<div class="flex justify-between items-center mb-6">

<h2 class="text-2xl font-semibold text-gray-800">
Payment Management
</h2>

<button class="px-4 py-2 rounded-md text-sm font-medium transition shadow-sm" class="border px-4 py-2 rounded-lg bg-white">
<i class="bi bi-download mr-2"></i> Export
</button>

</div>

<div class="border-b mb-6 flex gap-8 text-sm">

<a href="{{ route('admin.payments.index') }}"
class="pb-2 {{ !request('status') ? 'border-b-2 border-blue-600 text-blue-600' : 'text-gray-600' }}">
ALL
</a>

<a href="{{ route('admin.payments.index',['status'=>'success']) }}"
class="pb-2 {{ request('status')=='success' ? 'border-b-2 border-blue-600 text-blue-600' : 'text-gray-600' }}">
succeeded
</a>

<a href="{{ route('admin.payments.index',['status'=>'refunded']) }}"
class="pb-2 {{ request('status')=='refunded' ? 'border-b-2 border-blue-600 text-blue-600' : 'text-gray-600' }}">
refunded
</a>

<a href="{{ route('admin.payments.index',['status'=>'failed']) }}"
class="pb-2 {{ request('status')=='failed' ? 'border-b-2 border-blue-600 text-blue-600' : 'text-gray-600' }}">
failed
</a>

</div>


{{-- FILTER BAR --}}
<div class="bg-white rounded-xl shadow-sm border border-gray-200 border rounded-xl p-4 mb-6">

<div class="flex flex-wrap items-center gap-6">

<input class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:border-[#86b7fe] focus:ring-2 focus:ring-[#0d6efd40]" type="text"
placeholder="Phone, Email, Payment"
class="border rounded-lg px-4 py-2 w-64">

<select class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:border-[#86b7fe] focus:ring-2 focus:ring-[#0d6efd40]" class="border rounded-lg px-4 py-2">
<option>Select</option>
<option>Today</option>
<option>Last 7 days</option>
<option>Last 30 days</option>
</select>

<select class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:border-[#86b7fe] focus:ring-2 focus:ring-[#0d6efd40]" class="border rounded-lg px-4 py-2">
<option>Select</option>
<option>Less than ₹100</option>
<option>₹100 - ₹1000</option>
<option>More than ₹1000</option>
</select>

<select class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:border-[#86b7fe] focus:ring-2 focus:ring-[#0d6efd40]" class="border rounded-lg px-4 py-2">
<option>All</option>
<option>UPI</option>
<option>Card</option>
<option>Net Banking</option>
</select>

<select class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:border-[#86b7fe] focus:ring-2 focus:ring-[#0d6efd40]" class="border rounded-lg px-4 py-2">
<option>All</option>
<option>succeeded</option>
<option>failed</option>
<option>refunded</option>
</select>

</div>

</div>


{{-- TABLE --}}
<div class="bg-white rounded-xl shadow-sm border border-gray-200 border rounded-xl overflow-hidden">

<table class="min-w-full text-sm" class="w-full text-sm">

<th class="px-4 py-3 text-left font-semibold"ead class="bg-gray-100 text-xs uppercase text-gray-600" class=" text-gray-600">

<tr class="hover:bg-gray-50 transition">
<th class="px-4 py-3 text-left font-semibold" class="p-4 text-left">DATE & TIME</th>
<th class="px-4 py-3 text-left font-semibold" class="p-4 text-left">AMOUNT</th>
<th class="px-4 py-3 text-left font-semibold" class="p-4 text-left">STATUS</th>
<th class="px-4 py-3 text-left font-semibold" class="p-4 text-left">CUSTOMER DETAILS</th>
<th class="px-4 py-3 text-left font-semibold" class="p-4 text-left">PAYMENT METHOD</th>
<th class="px-4 py-3 text-left font-semibold" class="p-4 text-left">PAYMENT ID</th>
<th class="px-4 py-3 text-left font-semibold"></th>
</tr>

</thead>

<tbody>

@if($payments->count())

@foreach($payments as $payment)

<tr class="hover:bg-gray-50 transition" class="border-t">

<td class="px-4 py-3" class="p-4">
{{ $payment['date'] }}
</td>

<td class="px-4 py-3" class="p-4">
{{ $payment['amount'] }} INR
</td>

<td class="px-4 py-3" class="p-4">

@if($payment['status']=='success')
<span class="text-green-600 font-medium">✓ SUCCESS</span>

@elseif($payment['status']=='failed')
<span class="text-red-600 font-medium">✓ FAILED</span>

@else
<span class="text-green-600 font-medium">✓ PENDING</span>
@endif

</td>

<td class="px-4 py-3" class="p-4">

<div>{{ $payment['email'] }}</div>
<div class="text-gray-500 text-xs">{{ $payment['phone'] }}</div>

</td>

<td class="px-4 py-3" class="p-4">

@if($payment['method']=="ONLINE")
<span class="text-orange-500 mr-1">⚡</span> ONLINE
@else
<span class="text-orange-500 mr-1">⚡</span> COD
@endif

</td>

<td class="px-4 py-3" class="p-4">

<div class="text-blue-600">
{{ $payment['payment_id'] }}
</div>

<div class="text-xs text-gray-500">
Ref# - {{ $payment['ref'] }}
</div>

</td>

<td class="px-4 py-3" class="p-4 text-gray-400"><span class="text-gray-500 hover:text-gray-700 cursor-pointer">⋮</span></td>

</tr>

@endforeach

@else

<tr class="hover:bg-gray-50 transition">
<td class="px-4 py-3" colspan="7" class="text-center py-10 text-gray-500">
No payments found
</td>
</tr>

@endif

</tbody>

</table>

</div>


{{-- PAGINATION (UI ONLY) --}}
<div class="flex justify-end mt-6">

<div class="flex items-center gap-3">

<span class="text-gray-400">Previous</span>

<span class="bg-blue-100 px-3 py-1 rounded">1</span>

<span class="text-gray-400">Next</span>

</div>

</div>

</div>

@endsection