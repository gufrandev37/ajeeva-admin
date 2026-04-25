@extends('admin.layouts.app')

@section('title','Review Dashboard')

@section('content')

<div class="flex-1 overflow-y-auto  p-6">


{{-- HEADER --}}
<div class="mb-8">

<h1 class="text-3xl font-bold text-gray-900 mb-2">
Review Management Dashboard
</h1>

<p class="text-gray-600">
Monitor, moderate, and manage customer reviews
</p>

</div>



{{-- STATS --}}
<div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">


<div class="bg-white rounded-xl shadow-sm border border-gray-200 rounded-lg shadow p-6 flex items-center gap-6">

<i class="bi bi-eye text-primary text-3xl"></i>

<div>
<p class="text-sm text-gray-600">Total Reviews</p>
<p class="text-2xl font-bold">{{$stats['total']}}</p>
</div>

</div>



<div class="bg-white rounded-xl shadow-sm border border-gray-200 rounded-lg shadow p-6 flex items-center gap-6">

<i class="bi bi-clock text-warning text-3xl"></i>

<div>
<p class="text-sm text-gray-600">Pending Review</p>
<p class="text-2xl font-bold">{{$stats['pending']}}</p>
</div>

</div>



<div class="bg-white rounded-xl shadow-sm border border-gray-200 rounded-lg shadow p-6 flex items-center gap-6">

<i class="bi bi-flag text-danger text-3xl"></i>

<div>
<p class="text-sm text-gray-600">Flagged Reviews</p>
<p class="text-2xl font-bold">{{$stats['flagged']}}</p>
</div>

</div>



<div class="bg-white rounded-xl shadow-sm border border-gray-200 rounded-lg shadow p-6 flex items-center gap-6">

<i class="bi bi-check-circle text-success text-3xl"></i>

<div>
<p class="text-sm text-gray-600">Approved</p>
<p class="text-2xl font-bold">{{$stats['approved']}}</p>
</div>

</div>


</div>



{{-- FILTER BAR --}}
<div class="bg-white rounded-xl shadow-sm border border-gray-200 rounded-lg shadow mb-6 p-6 flex justify-between">

<h2 class="text-xl font-bold">Reviews</h2>

<div class="flex gap-3">

<select class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:border-[#86b7fe] focus:ring-2 focus:ring-[#0d6efd40]" class="border rounded px-3 py-2">

<option>All Status</option>
<option>Pending</option>
<option>Approved</option>
<option>Rejected</option>

</select>


<select class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:border-[#86b7fe] focus:ring-2 focus:ring-[#0d6efd40]" class="border rounded px-3 py-2">

<option>All Reviews</option>
<option>Flagged Only</option>
<option>Not Flagged</option>

</select>

</div>

</div>



{{-- REVIEWS TABLE --}}
<div class="bg-white rounded-xl shadow-sm border border-gray-200 rounded-lg shadow overflow-hidden">

<table class="min-w-full text-sm" class="w-full">

<th class="px-4 py-3 text-left font-semibold"ead class="bg-gray-100 text-xs uppercase text-gray-600" class=" text-xs uppercase text-gray-500">

<tr class="hover:bg-gray-50 transition">

<th class="px-4 py-3 text-left font-semibold" class="px-6 py-3"></th>
<th class="px-4 py-3 text-left font-semibold" class="px-6 py-3 text-left">Product & Customer</th>
<th class="px-4 py-3 text-left font-semibold" class="px-6 py-3 text-left">Rating & Review</th>
<th class="px-4 py-3 text-left font-semibold" class="px-6 py-3 text-left">Status</th>
<th class="px-4 py-3 text-left font-semibold" class="px-6 py-3 text-left">Flags</th>
<th class="px-4 py-3 text-left font-semibold" class="px-6 py-3 text-left">Date</th>
<th class="px-4 py-3 text-left font-semibold" class="px-6 py-3 text-left">Actions</th>

</tr>

</thead>


<tbody class="divide-y">


@forelse($reviews as $review)

<tr class="hover:bg-gray-50 transition" class="{{$review['flagged'] ? 'bg-gray-100':''}}">

<td class="px-4 py-3" class="px-6 py-4">
<input class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:border-[#86b7fe] focus:ring-2 focus:ring-[#0d6efd40]" type="checkbox">
</td>


<td class="px-4 py-3" class="px-6 py-4">

<div class="font-semibold">
{{$review['productName']}}
</div>

<div class="text-sm text-gray-500">
{{$review['customerName']}}
</div>

</td>



<td class="px-4 py-3" class="px-6 py-4 max-w-md">

<div class="text-yellow-400 mb-1">

@for($i=1;$i<=5;$i++)

@if($i <= $review['rating'])
★
@else
☆
@endif

@endfor

</div>

<p class="text-sm text-gray-700">
{{$review['comment']}}
</p>

</td>



<td class="px-4 py-3" class="px-6 py-4">

@if($review['status']=="approved")

<span class="px-2 py-1 text-xs rounded bg-green-100 text-green-700">
Approved
</span>

@elseif($review['status']=="pending")

<span class="px-2 py-1 text-xs rounded bg-yellow-100 text-yellow-700">
Pending
</span>

@else

<span class="px-2 py-1 text-xs rounded bg-red-100 text-red-700">
Rejected
</span>

@endif

</td>



<td class="px-4 py-3" class="px-6 py-4">

@if($review['flagged'])

<div class="text-red-600 text-xs font-semibold mb-1">
Flagged
</div>

@foreach($review['flaggedKeywords'] as $k)

<span class="bg-red-100 text-red-700 text-xs px-2 py-1 rounded mr-1">
{{$k}}
</span>

@endforeach

@else

<span class="text-gray-500 text-sm">
No flags
</span>

@endif

</td>



<td class="px-4 py-3" class="px-6 py-4 text-sm text-gray-500">
{{$review['date']}}
</td>



<td class="px-4 py-3" class="px-6 py-4 flex gap-2">

<button class="px-4 py-2 rounded-md text-sm font-medium transition shadow-sm" class="text-green-600">
<i class="bi bi-check-circle"></i>
</button>

<button class="px-4 py-2 rounded-md text-sm font-medium transition shadow-sm" class="text-red-600">
<i class="bi bi-x-circle"></i>
</button>

<button class="px-4 py-2 rounded-md text-sm font-medium transition shadow-sm" class="text-gray-600">
<i class="bi bi-trash"></i>
</button>

</td>


</tr>

@empty

<tr class="hover:bg-gray-50 transition">

<td class="px-4 py-3" colspan="7" class="text-center py-10 text-gray-500">

No reviews found matching your criteria.

</td>

</tr>

@endforelse


</tbody>

</table>

</div>



{{-- KEYWORDS PANEL --}}
<div class="mt-8 bg-white rounded-lg shadow p-6">

<h3 class="text-lg font-semibold mb-4 flex items-center gap-2">

<i class="bi bi-flag text-danger"></i>

Monitored Keywords

</h3>


<p class="text-sm text-gray-600 mb-4">

Reviews containing these keywords are automatically flagged.

</p>


<div class="flex flex-wrap gap-2">

@foreach($keywords as $keyword)

<span class="px-3 py-2 bg-gray-100 border rounded text-sm">

{{$keyword}}

</span>

@endforeach

</div>


<div class="mt-6 flex gap-2">

<input class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:border-[#86b7fe] focus:ring-2 focus:ring-[#0d6efd40]" type="text"
placeholder="Enter new keyword"
class="flex-1 border rounded px-3 py-2">

<button class="px-4 py-2 rounded-md text-sm font-medium transition shadow-sm" class="bg-red-600 text-white px-4 py-2 rounded">

Add Keyword

</button>

</div>

</div>



{{-- RECENT ACTIVITY --}}
<div class="mt-8 bg-white rounded-lg shadow p-6">

<h3 class="font-semibold mb-4">

Recent Activity

</h3>

<div class="space-y-3 text-sm">


<div class="flex items-center">

<i class="bi bi-check-circle text-success mr-3"></i>

Review for "Adventure Play Mat" approved by admin

<span class="ml-auto text-gray-500">2 hours ago</span>

</div>


<div class="flex items-center">

<i class="bi bi-flag text-danger mr-3"></i>

Review flagged for keywords "rash"

<span class="ml-auto text-gray-500">4 hours ago</span>

</div>


<div class="flex items-center">

<i class="bi bi-trash text-gray-600 mr-3"></i>

Spam review deleted

<span class="ml-auto text-gray-500">6 hours ago</span>

</div>


</div>

</div>



</div>

@endsection