{{-- resources/views/admin/dashboard/orders/show.blade.php --}}
@extends('admin.layouts.app')
@section('title', 'Order Details')

@section('content')
<div class="min-h-screen  py-8 px-4 sm:px-6 lg:px-8 overflow-auto">
<div class="max-w-7xl mx-auto pb-10">

    {{-- Header --}}
    <div class="mb-6">
        <a href="{{ route('admin.orders.index') }}"
           class="flex items-center gap-2 text-gray-600 hover:text-gray-900 mb-4 w-fit">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
            </svg>
            Back to Orders
        </a>
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-6">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Order Details</h1>
                <p class="text-gray-600 mt-1">Order ID: {{ $order->order_id ?? $order->id }}</p>
            </div>
            <div class="flex gap-3 flex-wrap">
                @php
                    $os = $order->order_status ?? '';
                    $osClass = match($os) {
                        'PLACED'      => 'bg-blue-100 text-blue-800',
                        'CONFIRMED'   => 'bg-green-100 text-green-800',
                        'PROCESSING'  => 'bg-yellow-100 text-yellow-800',
                        'SHIPPED'     => 'bg-indigo-100 text-indigo-800',
                        'DELIVERED'   => 'bg-green-100 text-green-800',
                        'CANCELLED'   => 'bg-red-100 text-red-800',
                        'RETURNED'    => 'bg-gray-100 text-gray-800',
                        default       => 'bg-gray-100 text-gray-800',
                    };
                    $ps = $order->payment_status ?? '';
                    $psClass = match($ps) {
                        'PENDING'  => 'bg-yellow-100 text-yellow-800',
                        'PAID'     => 'bg-green-100 text-green-800',
                        'FAILED'   => 'bg-red-100 text-red-800',
                        'REFUNDED' => 'bg-purple-100 text-purple-800',
                        default    => 'bg-gray-100 text-gray-800',
                    };
                @endphp
                <span class="px-4 py-2 rounded-full text-sm font-semibold {{ $osClass }}">
                    {{ $order->order_status ?? '—' }}
                </span>
                <span class="px-4 py-2 rounded-full text-sm font-semibold {{ $psClass }}">
                    {{ $order->payment_status ?? '—' }}
                </span>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- ── LEFT COLUMN ─────────────────────────────────────── --}}
        <div class="lg:col-span-2 space-y-6">

            {{-- Order Items --}}
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 rounded-lg shadow-sm p-6">
                <h2 class="text-xl font-semibold mb-4 flex items-center gap-2">
                    <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10"/>
                    </svg>
                    Order Items
                </h2>
                <div class="space-y-4">
                    @forelse($order->items ?? [] as $item)
                    <div class="flex gap-6 p-4 border border-gray-200 rounded-lg hover:shadow-md transition-shadow">
                        <img src="{{ $item->product_image ?? '/placeholder.png' }}"
                             alt="{{ $item->product_name ?? '' }}"
                             class="w-24 h-24 object-cover rounded-md">
                        <div class="flex-1">
                            <h3 class="font-semibold text-gray-900">{{ $item->product_name ?? '—' }}</h3>
                            <div class="text-sm text-gray-600 mt-1 space-y-1">
                                @if($item->color_name ?? false)
                                    <p>Color: {{ $item->color_name }}</p>
                                @endif
                                @if($item->age_group ?? false)
                                    <p>Age Group: {{ $item->age_group }}</p>
                                @endif
                                <p>Quantity: {{ $item->quantity ?? 0 }}</p>
                                <p class="font-semibold text-gray-900">
                                    Price: ₹{{ number_format($item->price_per_unit ?? 0, 2) }}
                                </p>
                            </div>
                        </div>
                        <div class="text-right">
                            <p class="font-bold text-lg text-gray-900">
                                ₹{{ number_format(($item->price_per_unit ?? 0) * ($item->quantity ?? 0), 2) }}
                            </p>
                        </div>
                    </div>
                    @empty
                    <p class="text-sm text-gray-500">No items found.</p>
                    @endforelse
                </div>
            </div>

            {{-- Shipping Address --}}
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 rounded-lg shadow-sm p-6">
                <h2 class="text-xl font-semibold mb-4 flex items-center gap-2">
                    <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                    Shipping Address
                </h2>
                <div class="space-y-2 text-gray-700 text-sm">
                    <p class="font-semibold">{{ $order->shipping_name ?? '—' }}</p>
                    <p>{{ $order->shipping_address ?? '—' }}</p>
                    <p>{{ $order->shipping_city ?? '' }}{{ $order->shipping_state ? ', '.$order->shipping_state : '' }} {{ $order->shipping_pincode ?? '' }}</p>
                    @if($order->shipping_phone ?? false)
                    <p class="flex items-center gap-2 mt-3">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                        </svg>
                        {{ $order->shipping_phone }}
                    </p>
                    @endif
                </div>
            </div>

            {{-- Courier / Shipping Details --}}
            @if($order->courier_awb ?? false)
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 rounded-lg shadow-sm p-6">
                <h2 class="text-xl font-semibold mb-4 flex items-center gap-2">
                    <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"/>
                    </svg>
                    Shipping Details
                </h2>
                <div class="space-y-3">
                    <div class="flex justify-between items-center p-3  rounded">
                        <span class="text-gray-600 text-sm">Courier</span>
                        <span class="font-semibold text-sm">{{ $order->courier_partner ?? 'N/A' }}</span>
                    </div>
                    <div class="flex justify-between items-center p-3  rounded">
                        <span class="text-gray-600 text-sm">Tracking Number (AWB)</span>
                        <span class="font-mono font-semibold text-sm">{{ $order->courier_awb }}</span>
                    </div>
                    @if($order->courier_label_url ?? false)
                    <a href="{{ $order->courier_label_url }}" target="_blank"
                       class="w-full flex items-center justify-center gap-2 px-4 py-2 bg-blue-600
                              text-white rounded-lg hover:bg-blue-700 transition-colors text-sm">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                        </svg>
                        Download Shipping Label
                    </a>
                    @endif
                </div>
            </div>
            @endif

        </div>

        {{-- ── RIGHT COLUMN ─────────────────────────────────────── --}}
        <div class="space-y-6">

            {{-- Order Summary --}}
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 rounded-lg shadow-sm p-6">
                <h2 class="text-xl font-semibold mb-4 flex items-center gap-2">
                    <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    Order Summary
                </h2>
                <div class="space-y-3">
                    <div class="flex justify-between text-gray-700 text-sm">
                        <span>Subtotal</span>
                        <span>₹{{ number_format($order->pricing_subtotal ?? 0, 2) }}</span>
                    </div>
                    @if(($order->pricing_discount ?? 0) > 0)
                    <div class="flex justify-between text-green-600 text-sm">
                        <span>Discount</span>
                        <span>-₹{{ number_format($order->pricing_discount, 2) }}</span>
                    </div>
                    @endif
                    @if($order->coupon_code ?? false)
                    <div class="flex justify-between text-sm text-gray-600">
                        <span>Coupon Applied</span>
                        <span class="font-mono bg-green-50 px-2 py-1 rounded text-xs">
                            {{ $order->coupon_code }}
                        </span>
                    </div>
                    @endif
                    <div class="flex justify-between text-gray-700 text-sm">
                        <span>Shipping Charges</span>
                        <span>₹{{ number_format($order->pricing_delivery ?? 0, 2) }}</span>
                    </div>
                    <hr class="border-gray-200">
                    <div class="flex justify-between text-lg font-bold text-gray-900">
                        <span>Total Amount</span>
                        <span>₹{{ number_format($order->pricing_total ?? $order->total ?? 0, 2) }}</span>
                    </div>
                </div>
            </div>

            {{-- Payment Details --}}
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 rounded-lg shadow-sm p-6">
                <h2 class="text-xl font-semibold mb-4 flex items-center gap-2">
                    <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
                    </svg>
                    Payment Details
                </h2>
                <div class="space-y-3">
                    <div class="flex justify-between items-center p-3  rounded">
                        <span class="text-gray-600 text-sm">Payment Method</span>
                        <span class="font-semibold text-sm uppercase">{{ $order->payment_method ?? '—' }}</span>
                    </div>
                    <div class="flex justify-between items-center p-3  rounded">
                        <span class="text-gray-600 text-sm">Payment Status</span>
                        <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $psClass }}">
                            {{ $order->payment_status ?? '—' }}
                        </span>
                    </div>
                    @if($order->transaction_id ?? false)
                    <div class="flex justify-between items-center p-3  rounded">
                        <span class="text-gray-600 text-sm">Transaction ID</span>
                        <span class="font-mono text-xs">{{ $order->transaction_id }}</span>
                    </div>
                    @endif
                </div>
            </div>

            {{-- Order Timeline --}}
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 rounded-lg shadow-sm p-6">
                <h2 class="text-xl font-semibold mb-4 flex items-center gap-2">
                    <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                    Order Timeline
                </h2>
                <div class="space-y-3">
                    <div class="flex items-start gap-3">
                        <svg class="w-5 h-5 text-gray-400 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <div>
                            <p class="text-sm font-semibold text-gray-900">Order Placed</p>
                            <p class="text-xs text-gray-600">
                                {{ \Carbon\Carbon::parse($order->created_at)->format('d M Y, h:i A') }}
                            </p>
                        </div>
                    </div>
                    @if($order->updated_at && $order->updated_at != $order->created_at)
                    <div class="flex items-start gap-3">
                        <svg class="w-5 h-5 text-green-500 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <div>
                            <p class="text-sm font-semibold text-gray-900">Last Updated</p>
                            <p class="text-xs text-gray-600">
                                {{ \Carbon\Carbon::parse($order->updated_at)->format('d M Y, h:i A') }}
                            </p>
                        </div>
                    </div>
                    @endif
                </div>
            </div>

        </div>
    </div>
</div>
</div>
@endsection