<div class="mb-4">
<label class="text-gray-300 text-xs">Stones</label>

<select name="stones"
class="w-full mt-1 bg-gray-800 text-white border border-gray-600 rounded px-2 py-1 text-sm">

<option value="">All</option>

@foreach($stones ?? [] as $stone)

<option value="{{ $stone }}"
{{ request('stones')==$stone ? 'selected':'' }}>
{{ $stone }}
</option>

@endforeach

</select>
</div>