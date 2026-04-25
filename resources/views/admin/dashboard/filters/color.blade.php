{{-- resources/views/admin/dashboard/filters/color.blade.php --}}
@extends('admin.layouts.app')

@section('title', isset($editColor) && $editColor ? 'Edit Color' : 'Add New Color')

@section('content')

<div class="flex-1 overflow-y-auto p-4 bg-gray-100 min-h-screen">
<div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 rounded-xl shadow-sm border border-gray-300">

    {{-- PAGE TITLE --}}
    <h1 class="text-lg font-medium mb-6 whitespace-nowrap">
        {{ isset($editColor) && $editColor ? 'Edit Color' : 'Add New Color' }}
    </h1>

    {{-- FLASH MESSAGES --}}
    @if(session('success'))
        <div id="flashMsg"
            class="mb-4 p-3 rounded-md text-white text-center text-sm bg-green-500">
            {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div id="flashMsg"
            class="mb-4 p-3 rounded-md text-white text-center text-sm bg-gray-1000">
            {{ session('error') }}
        </div>
    @endif
    @if($errors->any())
        <div class="mb-4 p-3 rounded-md text-white text-center text-sm bg-gray-1000">
            {{ $errors->first() }}
        </div>
    @endif

    {{-- ===== FORM SECTION ===== --}}
    <div class="space-y-6 text-sm p-4 border border-gray-300 rounded-lg  mb-8">
        <h2 class="font-medium text-gray-700">Select Color and Details</h2>

        <form
            action="{{ isset($editColor) && $editColor
                ? route('admin.colors.update', $editColor['_id'])
                : route('admin.colors.store') }}"
            method="POST">
            @csrf
            @if(isset($editColor) && $editColor)
                @method('PUT')
            @endif

            {{-- Hidden editing ID (for scroll-to-top UX reference) --}}
            @if(isset($editColor) && $editColor)
                <input class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:border-[#86b7fe] focus:ring-2 focus:ring-[#0d6efd40]" type="hidden" name="editingId" value="{{ $editColor['_id'] }}">
            @endif

            {{-- Color Picker --}}
            <div>
                <label for="colorPicker" class="block mb-2 whitespace-nowrap">Choose Color</label>
                <div class="flex items-center gap-6">
                    {{-- Native color input --}}
                    <input class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:border-[#86b7fe] focus:ring-2 focus:ring-[#0d6efd40]" type="color"
                        id="colorPicker"
                        name="hexCode"
                        value="{{ isset($editColor) && $editColor ? $editColor['hexCode'] : '#FFFFFF' }}"
                        class="w-16 h-16 rounded-md border-2 border-gray-300 cursor-pointer"
                        title="Select a color"
                        oninput="syncColorPreview(this.value)">

                    {{-- Hex label --}}
                    <span id="hexLabel" class="text-lg font-mono">
                        {{ strtoupper(isset($editColor) && $editColor ? $editColor['hexCode'] : '#FFFFFF') }}
                    </span>

                    {{-- Live preview swatch --}}
                    <div id="colorPreview"
                        class="w-16 h-16 rounded-md border border-gray-300 shadow-inner"
                        style="background-color: {{ isset($editColor) && $editColor ? $editColor['hexCode'] : '#FFFFFF' }}"
                        title="Current selected color preview">
                    </div>
                </div>
            </div>

            {{-- Color Name --}}
            <div>
                <label for="colorName" class="block mb-2 whitespace-nowrap">Color Name</label>
                <input class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:border-[#86b7fe] focus:ring-2 focus:ring-[#0d6efd40]" type="text"
                    id="colorName"
                    name="name"
                    value="{{ isset($editColor) && $editColor ? old('name', $editColor['name']) : old('name') }}"
                    placeholder="e.g., Red, Blue, Green"
                    class="border border-gray-300 rounded-md p-2 w-full focus:ring-blue-500 focus:border-blue-500 text-sm"
                    required>
            </div>

            {{-- Submit Button --}}
            <div class="flex items-center gap-3">
                <button class="px-4 py-2 rounded-md text-sm font-medium transition shadow-sm" type="submit"
                    class="bg-blue-600 text-white px-6 py-2 rounded-md whitespace-nowrap hover:bg-blue-700 transition-colors duration-200 shadow-md text-sm">
                    {{ isset($editColor) && $editColor ? 'Update Color' : 'Add Color' }}
                </button>

                @if(isset($editColor) && $editColor)
                    <a href="{{ route('admin.colors.index') }}"
                        class="text-sm text-gray-600 hover:text-gray-800 underline">
                        Cancel
                    </a>
                @endif
            </div>
        </form>
    </div>

    {{-- ===== SAVED COLORS TABLE ===== --}}
    @if(count($colors) > 0)
    <div class="mt-8 p-4 border border-gray-300 rounded-lg  shadow-sm">
        <h2 class="font-medium text-gray-700 mb-4">Saved Colors</h2>
        <div class="overflow-x-auto">
            <table class="min-w-full text-sm" class="min-w-full divide-y divide-gray-200">
                <th class="px-4 py-3 text-left font-semibold"ead class="bg-gray-100 text-xs uppercase text-gray-600" class="bg-gray-100">
                    <tr class="hover:bg-gray-50 transition">
                        <th class="px-4 py-3 text-left font-semibold" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider rounded-tl-lg">ID</th>
                        <th class="px-4 py-3 text-left font-semibold" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Name</th>
                        <th class="px-4 py-3 text-left font-semibold" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Hex Code</th>
                        <th class="px-4 py-3 text-left font-semibold" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Color</th>
                        <th class="px-4 py-3 text-left font-semibold" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider rounded-tr-lg">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($colors as $color)
                    <tr class="hover:bg-gray-50 transition" class="hover: transition-colors {{ isset($editColor) && $editColor && $editColor['_id'] === $color['_id'] ? 'bg-blue-50' : '' }}">
                        <td class="px-4 py-3" class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                            {{ $color['colorId'] }}
                        </td>
                        <td class="px-4 py-3" class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">
                            {{ $color['name'] }}
                        </td>
                        <td class="px-4 py-3" class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">
                            {{ $color['hexCode'] }}
                        </td>
                        <td class="px-4 py-3" class="px-6 py-4 whitespace-nowrap">
                            <div class="w-8 h-8 rounded-full border border-gray-200 shadow-sm"
                                style="background-color: {{ $color['hexCode'] }}"
                                title="{{ $color['hexCode'] }}">
                            </div>
                        </td>
                        <td class="px-4 py-3" class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                            <a href="{{ route('admin.colors.edit', $color['_id']) }}"
                                class="text-blue-600 hover:text-blue-900 transition-colors duration-200">
                                Edit
                            </a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @endif

</div>
</div>

<script>
// Sync hex label + preview swatch as user moves the color picker
function syncColorPreview(hex) {
    document.getElementById('hexLabel').textContent    = hex.toUpperCase();
    document.getElementById('colorPreview').style.backgroundColor = hex;
}
// Auto-dismiss flash message after 3 seconds
const flash = document.getElementById('flashMsg');
if (flash) setTimeout(() => flash.style.display = 'none', 3000);
</script>

@endsection