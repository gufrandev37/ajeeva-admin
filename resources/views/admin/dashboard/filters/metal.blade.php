<div class="mb-4">
<label class="text-gray-300 text-xs">Metal</label>

<select name="metal"
class="w-full mt-1 bg-gray-800 text-white border border-gray-600 rounded px-2 py-1 text-sm">

<option value="">All</option>

@foreach($metals ?? [] as $metal)

<option value="{{ $metal }}"
{{ request('metal')==$metal ? 'selected':'' }}>
{{ $metal }}
</option>

@endforeach

</select>
</div>