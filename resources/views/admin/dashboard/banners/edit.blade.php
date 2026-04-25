@extends('admin.layouts.app')

@section('title','Edit Banner')

@section('content')

<div class="flex-1 overflow-y-auto p-4">

<div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 max-w-4xl">

    <h2 class="text-lg font-semibold mb-6">Edit Banner</h2>

    {{-- TOP LABEL --}}
    <div class="bg-blue-500 text-white text-center py-2 rounded-lg mb-6">
        Editing banner: {{ ucfirst($banner->type) }} banner
    </div>

    <form action="{{ route('admin.banners.update',$banner->id) }}" 
          method="POST" 
          enctype="multipart/form-data"
          class="space-y-5">

        @csrf
        @method('PUT')

        {{-- TYPE --}}
        <div>
            <label class="text-sm text-gray-600">Banner Type</label>
            <select name="type" class="w-full border rounded-md px-3 py-2 mt-1">
                <option value="hero" {{ $banner->type=='hero' ? 'selected':'' }}>Hero banner</option>
                <option value="bottom" {{ $banner->type=='bottom' ? 'selected':'' }}>Bottom banner</option>
                <option value="offer" {{ $banner->type=='offer' ? 'selected':'' }}>Offer banner</option>
            </select>
        </div>

        {{-- THEME --}}
        <div>
            <label class="text-sm text-gray-600">Theme</label>
            <select name="theme" class="w-full border rounded-md px-3 py-2 mt-1">
                <option value="">Select Banner Theme</option>
                <option value="jewellery" {{ $banner->theme=='jewellery' ? 'selected':'' }}>Jewellery</option>
                <option value="sale" {{ $banner->theme=='sale' ? 'selected':'' }}>Sale</option>
            </select>
        </div>

        {{-- TITLE --}}
        <div>
            <label class="text-sm text-gray-600">Title</label>
            <input type="text" name="title"
            value="{{ $banner->title }}"
            class="w-full border rounded-md px-3 py-2 mt-1">
        </div>

        {{-- DESCRIPTION --}}
        <div>
            <label class="text-sm text-gray-600">Description</label>
            <textarea name="description"
            class="w-full border rounded-md px-3 py-2 mt-1">{{ $banner->description }}</textarea>
        </div>

        {{-- URL --}}
        <div>
            <label class="text-sm text-gray-600">Banner URL</label>
            <input type="text" name="url"
            value="{{ $banner->url }}"
            class="w-full border rounded-md px-3 py-2 mt-1">
        </div>

        {{-- IMAGES --}}
        <div class="grid grid-cols-2 gap-6">

            {{-- WEB IMAGE --}}
            <div>
                <label class="text-sm text-gray-600">Web Image</label>
                <input type="file" name="web_image"
                class="w-full border rounded-md px-3 py-2 mt-1">

                <p class="text-xs text-gray-400 mt-1">Required size: 1920x250 px</p>

                <img src="{{ asset('storage/'.$banner->web_image) }}"
                class="mt-3 rounded-lg border w-full h-32 object-cover">
            </div>

            {{-- MOBILE IMAGE --}}
            <div>
                <label class="text-sm text-gray-600">App Image</label>
                <input type="file" name="mobile_image"
                class="w-full border rounded-md px-3 py-2 mt-1">

                <p class="text-xs text-gray-400 mt-1">Required size: 1080x250 px</p>

                <img src="{{ asset('storage/'.$banner->mobile_image) }}"
                class="mt-3 rounded-lg border w-full h-32 object-cover">
            </div>

        </div>

        {{-- STATUS --}}
        <div>
            <label class="text-sm text-gray-600">Status</label>
            <select name="status" class="w-full border rounded-md px-3 py-2 mt-1">
                <option value="1" {{ $banner->status ? 'selected':'' }}>Active</option>
                <option value="0" {{ !$banner->status ? 'selected':'' }}>Inactive</option>
            </select>
        </div>

        {{-- BUTTONS --}}
        <div class="flex gap-3 pt-4">

            <button type="submit"
            class="bg-blue-600 text-white px-5 py-2 rounded-md">
                Update Banner
            </button>

            <a href="{{ route('admin.banners.index') }}"
            class="bg-gray-400 text-white px-5 py-2 rounded-md">
                Cancel
            </a>

        </div>

    </form>

</div>

</div>

@endsection