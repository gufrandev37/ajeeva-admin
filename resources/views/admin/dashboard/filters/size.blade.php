<div class="mb-4">
<label class="text-gray-300 text-xs">Sizes</label>

<select name="size"
class="w-full mt-1 bg-gray-800 text-white border border-gray-600 rounded px-2 py-1 text-sm">

<option value="">All</option>

@foreach($sizes ?? [] as $size)

<option value="{{ $size }}"
{{ request('size')==$size ? 'selected':'' }}>
{{ $size }}
</option>

@endforeach

</select>
</div>