@extends('admin.layouts.app')

@section('title','Coupon Analytics')

@section('content')

<div class="p-6 ">

<h1 class="text-2xl font-bold mb-6">Coupon Analytics</h1>

<div class="grid grid-cols-1 md:grid-cols-2 gap-6">

@foreach($coupons as $coupon)

<div
class="bg-white p-5 rounded-lg shadow hover:shadow-md cursor-pointer"
onclick="openModal('{{ $coupon['code'] }}')"
>

<div class="flex justify-between">

<h2 class="font-semibold text-lg">{{ $coupon['code'] }}</h2>

<span class="text-gray-500 text-sm">
Used: {{ $coupon['usedCount'] }}
</span>

</div>

<p class="text-gray-400 text-sm mt-2">
Click to see orders and user details
</p>

</div>

@endforeach

</div>


{{-- Modal --}}
<div id="modal"
class="hidden fixed inset-0 bg-black bg-opacity-50 flex justify-center items-start p-4">

<div class="bg-white rounded-xl shadow-sm border border-gray-200 rounded-lg w-full max-w-2xl p-6">

<button class="px-4 py-2 rounded-md text-sm font-medium transition shadow-sm" onclick="closeModal()" class="float-right">X</button>

<h2 class="text-xl font-bold mb-4">Orders</h2>

<table class="min-w-full text-sm" class="min-w-full border">

<th class="px-4 py-3 text-left font-semibold"ead class="bg-gray-100 text-xs uppercase text-gray-600" class="bg-gray-100">
<tr class="hover:bg-gray-50 transition">
<th class="px-4 py-3 text-left font-semibold" class="px-4 py-2">#</th>
<th class="px-4 py-3 text-left font-semibold" class="px-4 py-2">Order ID</th>
<th class="px-4 py-3 text-left font-semibold" class="px-4 py-2">User</th>
<th class="px-4 py-3 text-left font-semibold" class="px-4 py-2">Phone</th>
</tr>
</thead>

<tbody id="ordersBody"></tbody>

</table>

</div>

</div>

<script>

const couponData = @json($coupons);

function openModal(code){

let coupon = couponData.find(c=>c.code===code)

let html=""

coupon.orders.forEach((o,i)=>{
html+=`
<tr class="hover:bg-gray-50 transition">
<td class="px-4 py-3" class="px-4 py-2">${i+1}</td>
<td class="px-4 py-3" class="px-4 py-2">${o.orderId}</td>
<td class="px-4 py-3" class="px-4 py-2">${o.user}</td>
<td class="px-4 py-3" class="px-4 py-2">${o.phone}</td>
</tr>`
})

document.getElementById("ordersBody").innerHTML=html

document.getElementById("modal").classList.remove("hidden")

}

function closeModal(){
document.getElementById("modal").classList.add("hidden")
}

</script>

@endsection