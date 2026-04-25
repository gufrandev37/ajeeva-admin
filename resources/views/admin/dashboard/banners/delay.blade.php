@extends('admin.layouts.app')

@section('title','Delay Banners')

@section('content')

<div class="flex-1 overflow-y-auto p-4 space-y-6">

{{-- LOGIN BANNER --}}
<div x-data="{ edit:false }" class="bg-white rounded-xl border border-red-100 p-6">

    <div class="flex justify-between items-center mb-6">
        <h2 class="text-[16px] font-semibold text-gray-800">Login Banner</h2>

        <button x-show="!edit" @click="edit = true"
        class="bg-yellow-100 text-yellow-700 px-4 py-2 rounded-lg text-sm font-medium">
            <i class="fa-solid fa-pen mr-1"></i> Edit Banner
        </button>
    </div>

    <div class="grid grid-cols-2 gap-10 items-start">

        {{-- IMAGE --}}
        <div>
            <div class="border rounded-lg h-[220px] flex items-center justify-center bg-gray-50">
                @if($loginBanner)
                    <img src="{{ asset('storage/'.$loginBanner->web_image) }}"
                    class="h-full object-contain rounded-lg">
                @else
                    <span class="text-gray-400 text-sm">Login Banner Preview</span>
                @endif
            </div>

            {{-- Upload --}}
            <div x-show="edit" class="mt-4 text-center">
                <input type="file" name="login_image" class="hidden" id="loginUpload">
                <label for="loginUpload"
                class="cursor-pointer bg-gray-100 px-4 py-2 rounded-md text-sm inline-flex items-center gap-2 hover:bg-gray-200">
                    <i class="fa-solid fa-upload"></i> Upload New Image
                </label>
            </div>
        </div>

        {{-- VIEW MODE --}}
        <div x-show="!edit" class="space-y-5">
            <div>
                <label class="text-sm text-gray-600">Open Delay (in seconds)</label>
                <div class="w-full border rounded-md px-3 py-2 mt-1 bg-gray-100">
                    {{ $loginBanner->open_delay ?? '-' }}
                </div>
            </div>

            <div>
                <label class="text-sm text-gray-600">Close Delay (in seconds)</label>
                <div class="w-full border rounded-md px-3 py-2 mt-1 bg-gray-100">
                    {{ $loginBanner->close_delay ?? '-' }}
                </div>
            </div>
        </div>

        {{-- EDIT MODE --}}
        <form x-show="edit" method="POST"
        action="{{ route('admin.banners.delay.update') }}"
        enctype="multipart/form-data"
        class="space-y-5">
            @csrf

            <input type="hidden" name="type" value="login">

            <div>
                <label class="text-sm text-gray-600">Open Delay</label>
                <input type="number" name="login_open"
                value="{{ $loginBanner->open_delay ?? '' }}"
                class="w-full border rounded-md px-3 py-2 mt-1">
            </div>

            <div>
                <label class="text-sm text-gray-600">Close Delay</label>
                <input type="number" name="login_close"
                value="{{ $loginBanner->close_delay ?? '' }}"
                class="w-full border rounded-md px-3 py-2 mt-1">
            </div>

            <div class="flex gap-3">
                <button class="bg-green-100 text-green-700 px-4 py-2 rounded-md text-sm font-medium">
                    Save Changes
                </button>

                <button type="button" @click="edit=false"
                class="bg-gray-200 px-4 py-2 rounded-md text-sm">
                    Cancel
                </button>
            </div>

        </form>

    </div>

</div>


{{-- LOGOUT BANNER --}}
<div x-data="{ edit:false }" class="bg-white rounded-xl border border-red-100 p-6">

    <div class="flex justify-between items-center mb-6">
        <h2 class="text-[16px] font-semibold text-gray-800">Logout Banner</h2>

        <button x-show="!edit" @click="edit = true"
        class="bg-yellow-100 text-yellow-700 px-4 py-2 rounded-lg text-sm font-medium">
            <i class="fa-solid fa-pen mr-1"></i> Edit Banner
        </button>
    </div>

    <div class="grid grid-cols-2 gap-10 items-start">

        {{-- IMAGE --}}
        <div>
            <div class="border rounded-lg h-[220px] flex items-center justify-center bg-gray-50">
                @if($logoutBanner)
                    <img src="{{ asset('storage/'.$logoutBanner->web_image) }}"
                    class="h-full object-contain rounded-lg">
                @else
                    <span class="text-gray-400 text-sm">Logout Banner Preview</span>
                @endif
            </div>

            {{-- Upload --}}
            <div x-show="edit" class="mt-4 text-center">
                <input type="file" name="logout_image" class="hidden" id="logoutUpload">
                <label for="logoutUpload"
                class="cursor-pointer bg-gray-100 px-4 py-2 rounded-md text-sm inline-flex items-center gap-2 hover:bg-gray-200">
                    <i class="fa-solid fa-upload"></i> Upload New Image
                </label>
            </div>
        </div>

        {{-- VIEW MODE --}}
        <div x-show="!edit" class="space-y-5">
            <div>
                <label class="text-sm text-gray-600">Open Delay</label>
                <div class="w-full border rounded-md px-3 py-2 mt-1 bg-gray-100">
                    {{ $logoutBanner->open_delay ?? '-' }}
                </div>
            </div>

            <div>
                <label class="text-sm text-gray-600">Close Delay</label>
                <div class="w-full border rounded-md px-3 py-2 mt-1 bg-gray-100">
                    {{ $logoutBanner->close_delay ?? '-' }}
                </div>
            </div>
        </div>

        {{-- EDIT MODE --}}
        <form x-show="edit" method="POST"
        action="{{ route('admin.banners.delay.update') }}"
        enctype="multipart/form-data"
        class="space-y-5">
            @csrf

            <input type="hidden" name="type" value="logout">

            <div>
                <label class="text-sm text-gray-600">Open Delay</label>
                <input type="number" name="logout_open"
                value="{{ $logoutBanner->open_delay ?? '' }}"
                class="w-full border rounded-md px-3 py-2 mt-1">
            </div>

            <div>
                <label class="text-sm text-gray-600">Close Delay</label>
                <input type="number" name="logout_close"
                value="{{ $logoutBanner->close_delay ?? '' }}"
                class="w-full border rounded-md px-3 py-2 mt-1">
            </div>

            <div class="flex gap-3">
                <button class="bg-green-100 text-green-700 px-4 py-2 rounded-md text-sm font-medium">
                    Save Changes
                </button>

                <button type="button" @click="edit=false"
                class="bg-gray-200 px-4 py-2 rounded-md text-sm">
                    Cancel
                </button>
            </div>

        </form>

    </div>

</div>

</div>

@endsection