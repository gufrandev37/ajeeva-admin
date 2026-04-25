@extends('admin.layouts.app')
@section('title','Age Groups')

@section('content')

<div class="p-4">

<div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 rounded-xl shadow-sm border border-gray-200">

<h2 class="text-lg font-semibold text-gray-700 mb-4">
Age Groups
</h2>

<div class="overflow-x-auto rounded-lg border border-gray-200">

<table class="min-w-full text-sm" class="min-w-full divide-y divide-gray-100">

<th class="px-4 py-3 text-left font-semibold"ead class="bg-gray-100 text-xs uppercase text-gray-600" class="bg-gray-50">
<tr class="hover:bg-gray-50 transition">

<th class="px-4 py-3 text-left font-semibold" class="px-4 py-3 text-xs text-gray-500">SR NO.</th>
<th class="px-4 py-3 text-left font-semibold" class="px-4 py-3 text-xs text-gray-500">IMAGE</th>
<th class="px-4 py-3 text-left font-semibold" class="px-4 py-3 text-xs text-gray-500">AGE GROUP ID</th>
<th class="px-4 py-3 text-left font-semibold" class="px-4 py-3 text-xs text-gray-500">AGE GROUP NAME</th>
<th class="px-4 py-3 text-left font-semibold" class="px-4 py-3 text-xs text-gray-500">ACTION</th>

</tr>
</thead>

<tbody class="bg-white divide-y divide-gray-100">

@foreach($ageGroups as $i=>$age)

<tr class="hover:bg-gray-50 transition">

<td class="px-4 py-3" class="px-4 py-3 text-sm text-gray-600">
{{ $i+1 }}
</td>

<td class="px-4 py-3" class="px-4 py-3">
<div class="w-10 h-10 rounded-full bg-gray-200"></div>
</td>

<td class="px-4 py-3" class="px-4 py-3 text-sm font-medium text-gray-700">
{{ $age['age_group_id'] }}
</td>

<td class="px-4 py-3" class="px-4 py-3 text-sm text-gray-700">
{{ $age['age_group_name'] }}
</td>

<td class="px-4 py-3" class="px-4 py-3">

<a href="{{ route('admin.age-groups.edit',$age['id']) }}"
class="text-blue-500 flex items-center gap-1">

<i class="fa fa-pen"></i> Edit

</a>

</td>

</tr>

@endforeach

</tbody>

</table>

</div>

</div>

</div>

@endsection