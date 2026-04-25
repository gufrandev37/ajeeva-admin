@extends('admin.layouts.app')

@section('title','Add Banner')

@section('content')

<div class="flex-1 overflow-y-auto p-4">

<div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 max-w-3xl">

    <h2 class="text-lg font-semibold mb-6">Add New Banner</h2>

    <form action="{{ route('admin.banners.store') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
        @csrf

        {{-- Banner Type --}}
        <div>
            <label class="text-sm text-gray-600">Banner Type</label>
            <select name="type" class="w-full border border-gray-300 rounded-md px-3 py-2 mt-1">
                <option value="">Select Banner Type</option>
                <option value="hero">Hero</option>
                <option value="bottom">Bottom</option>
                <option value="offer">Offer</option>
            </select>
        </div>

        {{-- Theme --}}
        <div>
            <label class="text-sm text-gray-600">Theme</label>
            <select name="theme" class="w-full border border-gray-300 rounded-md px-3 py-2 mt-1">
                <option value="">Select Banner Theme</option>
                <option value="jewellery">Jewellery</option>
                <option value="sale">Sale</option>
            </select>
        </div>

        {{-- Title --}}
        <div>
            <label class="text-sm text-gray-600">Title</label>
            <input type="text" name="title"
            class="w-full border border-gray-300 rounded-md px-3 py-2 mt-1"
            placeholder="e.g. Summer Sale">
        </div>

        {{-- Description --}}
        <div>
            <label class="text-sm text-gray-600">Description</label>
            <textarea name="description"
            class="w-full border border-gray-300 rounded-md px-3 py-2 mt-1"
            placeholder="e.g. Up to 50% off"></textarea>
        </div>

        {{-- URL --}}
        <div>
            <label class="text-sm text-gray-600">Banner URL</label>
            <input type="text" name="url"
            class="w-full border border-gray-300 rounded-md px-3 py-2 mt-1"
            placeholder="https://example.com">
        </div>

        {{-- WEB IMAGE --}}
        <div>
            <label class="text-sm text-gray-600">Web Image</label>
            <input type="file" name="web_image"
            class="w-full border border-gray-300 rounded-md px-3 py-2 mt-1">
        </div>

        {{-- MOBILE IMAGE --}}
        <div>
            <label class="text-sm text-gray-600">Mobile Image</label>
            <input type="file" name="mobile_image"
            class="w-full border border-gray-300 rounded-md px-3 py-2 mt-1">
        </div>

        {{-- BUTTONS --}}
        <div class="flex gap-3 pt-4">

            <button type="submit"
            class="bg-blue-600 text-white px-5 py-2 rounded-md">
                Add Banner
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