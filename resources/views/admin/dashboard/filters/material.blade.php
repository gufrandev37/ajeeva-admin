{{-- resources/views/admin/dashboard/filters/material.blade.php --}}
@extends('admin.layouts.app')

@section('title', 'Add New Material')

@section('content')

<div class="flex-1 overflow-y-auto p-4 bg-gray-100 min-h-screen">
<div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 rounded-xl shadow-sm border border-gray-300">

    {{-- PAGE TITLE --}}
    <h1 class="text-lg font-medium mb-6 whitespace-nowrap">Add New Material</h1>

    {{-- FLASH MESSAGES --}}
    @if(session('success'))
        <div id="flashMsg"
            class="mb-4 p-3 rounded-md text-white text-center text-sm bg-green-500">
            {{ session('success') }}
        </div>
    @endif
    @if(session('error') || session('info'))
        <div id="flashMsg"
            class="mb-4 p-3 rounded-md text-white text-center text-sm
            {{ session('error') ? 'bg-gray-1000' : 'bg-blue-500' }}">
            {{ session('error') ?? session('info') }}
        </div>
    @endif
    @if($errors->any())
        <div class="mb-4 p-3 rounded-md text-white text-center text-sm bg-gray-1000">
            {{ $errors->first() }}
        </div>
    @endif

    {{-- ===== FORM SECTION ===== --}}
    <div class="space-y-6 text-sm p-4 border border-gray-300 rounded-lg  mb-8">
        <h2 class="font-medium text-gray-700">Enter Material Name</h2>

        <form action="{{ route('admin.materials.store') }}" method="POST">
            @csrf

            {{-- Material Name --}}
            <div>
                <label for="materialName" class="block mb-2 whitespace-nowrap">Material Name</label>
                <input class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:border-[#86b7fe] focus:ring-2 focus:ring-[#0d6efd40]" type="text"
                    id="materialName"
                    name="name"
                    value="{{ old('name') }}"
                    placeholder="e.g., Cotton, Plastic, Wood"
                    class="border border-gray-300 rounded-md p-2 w-full focus:ring-blue-500 focus:border-blue-500 text-sm"
                    required>
            </div>

            {{-- Submit --}}
            <button class="px-4 py-2 rounded-md text-sm font-medium transition shadow-sm" type="submit"
                class="bg-blue-600 text-white px-6 py-2 rounded-md whitespace-nowrap hover:bg-blue-700 transition-colors duration-200 shadow-md text-sm mt-2">
                Add Material
            </button>
        </form>
    </div>

    {{-- ===== SAVED MATERIALS TABLE ===== --}}
    @if(count($materials) > 0)
    <div class="mt-8 p-4 border border-gray-300 rounded-lg  shadow-sm">
        <h2 class="font-medium text-gray-700 mb-4">Saved Materials</h2>
        <div class="overflow-x-auto">
            <table class="min-w-full text-sm" class="min-w-full divide-y divide-gray-200">
                <th class="px-4 py-3 text-left font-semibold"ead class="bg-gray-100 text-xs uppercase text-gray-600" class="bg-gray-100">
                    <tr class="hover:bg-gray-50 transition">
                        <th class="px-4 py-3 text-left font-semibold" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider rounded-tl-lg">ID</th>
                        <th class="px-4 py-3 text-left font-semibold" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Name</th>
                        <th class="px-4 py-3 text-left font-semibold" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider rounded-tr-lg">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($materials as $material)
                    <tr class="hover:bg-gray-50 transition" class="hover: transition-colors">
                        <td class="px-4 py-3" class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                            {{ $material['materialId'] }}
                        </td>
                        <td class="px-4 py-3" class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">
                            {{ $material['name'] }}
                        </td>
                        <td class="px-4 py-3" class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                            <form action="{{ route('admin.materials.destroy', $material['_id']) }}"
                                  method="POST" class="inline"
                                  onsubmit="return confirm('Remove this material?')">
                                @csrf
                                @method('DELETE')
                                <button class="px-4 py-2 rounded-md text-sm font-medium transition shadow-sm" type="submit"
                                    class="text-red-600 hover:text-red-900 transition-colors duration-200">
                                    Remove
                                </button>
                            </form>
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
// Auto-dismiss flash message after 3 seconds
const flash = document.getElementById('flashMsg');
if (flash) setTimeout(() => flash.style.display = 'none', 3000);
</script>

@endsection