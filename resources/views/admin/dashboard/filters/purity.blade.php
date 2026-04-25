<div class="mb-4">
<label class="text-gray-300 text-xs">Purity</label>

<select name="purity"
class="w-full mt-1 bg-gray-800 text-white border border-gray-600 rounded px-2 py-1 text-sm">

<option value="">All</option>

@foreach($purities ?? [] as $purity)

<option value="{{ $purity }}"
{{ request('purity')==$purity ? 'selected':'' }}>
{{ $purity }}
</option>

@endforeach

</select>
</div>