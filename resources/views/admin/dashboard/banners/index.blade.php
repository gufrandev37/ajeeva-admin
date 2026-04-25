@extends('admin.layouts.app')

@section('title','Banners')

@section('content')

<div class="flex-1 overflow-y-auto p-4">

<div class="bg-white rounded-xl border border-red-100 p-6">

    {{-- HEADER --}}
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-[18px] font-semibold text-gray-800">Banners</h2>

        <a href="{{ route('admin.banners.create') }}"
        class="bg-red-100 text-red-600 px-5 py-2 rounded-lg text-sm font-medium hover:bg-red-200 transition">
            + Add New Banner
        </a>
    </div>

    {{-- TABLE --}}
    <div class="overflow-x-auto border border-red-100 rounded-xl">

        <table class="w-full">

            {{-- HEADER --}}
            <thead class="bg-gray-100 text-gray-500 text-[12px] uppercase">
                <tr>
                    <th class="px-6 py-4 text-left">SR NO.</th>
                    <th class="px-6 py-4 text-left">IMAGE</th>
                    <th class="px-6 py-4 text-left">BANNER GROUP</th>
                    <th class="px-6 py-4 text-left">TITLES</th>
                    <th class="px-6 py-4 text-left">ACTION</th>
                </tr>
            </thead>

            <tbody>

            @forelse($banners as $group => $items)

                {{-- GROUP HEADER --}}
                <tr class="bg-[#f8f9fb] border-t">
                    <td colspan="5" class="px-6 py-4 font-semibold text-gray-700 text-[15px] capitalize">
                        {{ strtolower($group) }} banner ({{ $items->count() }})
                    </td>
                </tr>

                @foreach($items as $banner)

                <tr class="border-t hover:bg-gray-50 transition">

                    {{-- SR --}}
                    <td class="px-6 py-6 text-gray-600 text-sm">
                        {{ $loop->iteration }}
                    </td>

                    {{-- IMAGE --}}
                    <td class="px-6 py-6">
                        <div class="flex gap-6">

                            <div class="text-center">
                                <img src="{{ asset('storage/'.$banner->web_image) }}"
                                class="w-[70px] h-[70px] object-cover rounded-lg border">
                                <p class="text-[11px] text-gray-400 mt-2">Web</p>
                            </div>

                            <div class="text-center">
                                <img src="{{ asset('storage/'.$banner->mobile_image) }}"
                                class="w-[70px] h-[70px] object-cover rounded-lg border">
                                <p class="text-[11px] text-gray-400 mt-2">Mobile</p>
                            </div>

                        </div>
                    </td>

                    {{-- BANNER GROUP --}}
                    <td class="px-6 py-6">
                        <div class="text-[15px] font-medium text-gray-800">
                            {{ $banner->title }}
                        </div>
                        <div class="text-[12px] text-gray-400 mt-1">
                            {{ ucfirst($banner->type) }}
                        </div>
                    </td>

                    {{-- TITLES --}}
                    <td class="px-6 py-6 text-[14px] text-gray-600 leading-relaxed">
                        {{ $banner->description }}
                    </td>

                    {{-- ACTION --}}
                    <td class="px-6 py-6">

                        <div class="flex items-center gap-5">

                            {{-- STATUS --}}
                            <span class="px-3 py-1 text-[12px] rounded-full font-medium
                                {{ $banner->status ? 'bg-green-100 text-green-600' : 'bg-red-100 text-red-600' }}">
                                {{ $banner->status ? 'Active' : 'Inactive' }}
                            </span>

                            {{-- EDIT --}}
                            <a href="{{ route('admin.banners.edit',$banner->id) }}"
                            class="text-yellow-500 hover:text-yellow-600 text-[14px]">
                                <i class="fa-solid fa-pen"></i>
                            </a>

                            {{-- DELETE --}}
                            <form method="POST"
                            action="{{ route('admin.banners.delete',$banner->id) }}"
                            onsubmit="return confirm('Delete banner?')">
                                @csrf
                                @method('DELETE')

                                <button class="text-red-500 hover:text-red-600 text-[14px]">
                                    <i class="fa-solid fa-trash"></i>
                                </button>
                            </form>

                        </div>

                    </td>

                </tr>

                @endforeach

            @empty

                <tr>
                    <td colspan="5" class="text-center py-10 text-gray-400 text-sm">
                        No Banners Found
                    </td>
                </tr>

            @endforelse

            </tbody>

        </table>

    </div>

</div>

</div>

@endsection