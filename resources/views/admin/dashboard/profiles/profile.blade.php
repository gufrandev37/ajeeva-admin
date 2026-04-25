@extends('admin.layouts.app')

@section('title','Admin Profile')

@section('content')

<div class="min-h-screen flex items-center justify-center  p-4">

    {{-- Static data for now --}}
    @php
        $admin = [
            'email' => 'admin@gmail.com',
            '_id' => '68aef45b5da19456aeb8ef08',
            'date' => '2025-08-27'
        ];
    @endphp

    {{--
        Dynamic version later

        $admin = auth()->user();

        email  -> $admin->email
        id     -> $admin->_id
        date   -> $admin->created_at
    --}}

    <div class="w-full max-w-md rounded-2xl bg-white shadow-lg">
        <div class="p-6">

            {{-- Profile Header --}}
            <div class="flex flex-col items-center text-center mb-6">

                <div class="h-20 w-20 rounded-full bg-black text-white flex items-center justify-center text-3xl font-semibold mb-3">
                    {{ strtoupper(substr($admin['email'],0,1)) }}

                    {{-- Dynamic --}}
                    {{-- {{ strtoupper(substr($admin->email,0,1)) }} --}}
                </div>

                <h2 class="text-xl font-bold">
                    Admin Profile
                </h2>

                <p class="text-sm text-gray-500">
                    System Administrator
                </p>

            </div>


            {{-- Profile Info --}}
            <div class="space-y-4">

                {{-- Email --}}
                <div class="flex items-center gap-3 p-3 rounded-xl bg-gray-100">
                    
                    <i class="bi bi-envelope text-gray-600"></i>

                    <div>
                        <p class="text-xs text-gray-500">Email</p>

                        <p class="text-sm font-medium">
                            {{ $admin['email'] }}

                            {{-- Dynamic --}}
                            {{-- {{ $admin->email }} --}}
                        </p>
                    </div>

                </div>


                {{-- Admin ID --}}
                <div class="flex items-center gap-3 p-3 rounded-xl bg-gray-100">

                    <i class="bi bi-shield text-gray-600"></i>

                    <div>
                        <p class="text-xs text-gray-500">Admin ID</p>

                        <p class="text-sm font-medium break-all">
                            {{ $admin['_id'] }}

                            {{-- Dynamic --}}
                            {{-- {{ $admin->_id }} --}}
                        </p>
                    </div>

                </div>


                {{-- Created Date --}}
                <div class="flex items-center gap-3 p-3 rounded-xl bg-gray-100">

                    <i class="bi bi-calendar text-gray-600"></i>

                    <div>
                        <p class="text-xs text-gray-500">Created On</p>

                        <p class="text-sm font-medium">
                            {{ \Carbon\Carbon::parse($admin['date'])->format('m/d/Y') }}

                            {{-- Dynamic --}}
                            {{-- {{ $admin->created_at->format('m/d/Y') }} --}}
                        </p>
                    </div>

                </div>


            </div>
        </div>
    </div>

</div>

@endsection