
@extends('admin.layouts.app')
@section('title', 'Payment Details')

@section('content')
<div class="h-full p-6 overflow-y-auto ">
<div class="max-w-7xl mx-auto">

    <a href="{{ route('admin.payments.index') }}"
       class="mb-6 inline-flex items-center gap-2 text-sm text-gray-600 hover:text-gray-900 transition">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
        </svg>
        Back to Payments
    </a>

    @if(!$payment)
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 rounded-lg border border-gray-200 shadow-sm p-12 text-center text-gray-500">
            No payment data found
        </div>
    @else
    @php
        $statusMap = [
            'SUCCESS'  => 'bg-green-100 text-green-800',
            'FAILED'   => 'bg-red-100 text-red-800',
            'PENDING'  => 'bg-yellow-100 text-yellow-800',
            'REFUNDED' => 'bg-blue-100 text-blue-800',
        ];
        $sClass = $statusMap[$payment->status ?? ''] ?? 'bg-gray-100 text-gray-800';
    @endphp
    <div class="space-y-6">

       
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 rounded-lg border border-gray-200 shadow-sm p-6">
            <div class="flex flex-col lg:flex-row lg:items-start lg:justify-between gap-6">
                <div class="flex-1">
                    <div class="flex items-center gap-3 mb-2">
                        <h1 class="text-3xl font-bold text-gray-900">₹{{ $payment->amount }}</h1>
                        <span class="px-3 py-1 rounded-full text-sm font-medium {{ $sClass }}">
                            {{ $payment->status ?? '—' }}
                        </span>
                    </div>
                    <p class="text-sm text-gray-500 mb-4">
                        Payment ID: <span class="text-blue-600 font-medium">{{ $payment->payment_id }}</span>
                    </p>
                    <div class="grid grid-cols-2 gap-6 text-sm">
                        <div>
                            <span class="text-gray-500">Reference:</span>
                            <p class="font-medium text-gray-900">{{ $payment->reference_number ?? '—' }}</p>
                        </div>
                        <div>
                            <span class="text-gray-500">Gateway:</span>
                            <p class="font-medium text-gray-900">{{ $payment->payment_gateway ?? '—' }}</p>
                        </div>
                        <div>
                            <span class="text-gray-500">Method:</span>
                            <p class="font-medium text-gray-900 flex items-center gap-1">
                                <span class="text-lg">⚡</span>{{ $payment->payment_method ?? '—' }}
                            </p>
                        </div>
                        <div>
                            <span class="text-gray-500">Transaction ID:</span>
                            <p class="font-medium text-gray-900">{{ $payment->gateway_transaction_id ?? '—' }}</p>
                        </div>
                    </div>
                </div>
                <div class="lg:w-80 space-y-3">
                    <div class="flex items-center gap-2 text-sm">
                        <svg class="w-4 h-4 text-gray-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <div>
                            <p class="text-gray-500">Initiated</p>
                            <p class="font-medium text-gray-900">
                                {{ $payment->initiated_at ? \Carbon\Carbon::parse($payment->initiated_at)->format('d M Y, h:i A') : '—' }}
                            </p>
                        </div>
                    </div>
                    <div class="flex items-center gap-2 text-sm">
                        <svg class="w-4 h-4 text-green-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        <div>
                            <p class="text-gray-500">Processed</p>
                            <p class="font-medium text-gray-900">
                                {{ $payment->processed_at ? \Carbon\Carbon::parse($payment->processed_at)->format('d M Y, h:i A') : '—' }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    
        <div class="grid lg:grid-cols-2 gap-6">
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 rounded-lg border border-gray-200 shadow-sm p-6">
                <h2 class="text-lg font-semibold text-gray-900 mb-4 flex items-center gap-2">
                    <div class="w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center">👤</div>
                    Customer Details
                </h2>
                <div class="space-y-3 text-sm">
                    <div><p class="text-xs text-gray-500 uppercase mb-1">Name</p><p class="font-medium text-gray-900">{{ $payment->customer_name ?? '—' }}</p></div>
                    <div><p class="text-xs text-gray-500 uppercase mb-1">Email</p><p class="font-medium text-gray-900">{{ $payment->customer_email ?? '—' }}</p></div>
                    <div><p class="text-xs text-gray-500 uppercase mb-1">Phone</p><p class="font-medium text-gray-900">+91 {{ $payment->customer_phone ?? '—' }}</p></div>
                </div>
            </div>
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 rounded-lg border border-gray-200 shadow-sm p-6">
                <h2 class="text-lg font-semibold text-gray-900 mb-4 flex items-center gap-2">
                    <div class="w-8 h-8 bg-purple-100 rounded-lg flex items-center justify-center">
                        <svg class="w-4 h-4 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10"/>
                        </svg>
                    </div>
                    Order Information
                </h2>
                <div class="space-y-3 text-sm">
                    <div><p class="text-xs text-gray-500 uppercase mb-1">Order ID</p><p class="font-medium text-gray-900">{{ $payment->order_id ?? '—' }}</p></div>
                    <div><p class="text-xs text-gray-500 uppercase mb-1">Order Status</p><p class="font-medium text-gray-900">{{ $payment->order_status ?? '—' }}</p></div>
                    <div><p class="text-xs text-gray-500 uppercase mb-1">Payment Status</p><p class="font-medium text-gray-900">{{ $payment->order_payment_status ?? '—' }}</p></div>
                    <div><p class="text-xs text-gray-500 uppercase mb-1">Delivery Type</p><p class="font-medium text-gray-900">{{ $payment->delivery_type ?? '—' }}</p></div>
                </div>
            </div>
        </div>

        
        @if(($payment->items ?? collect())->count())
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 rounded-lg border border-gray-200 shadow-sm p-6">
            <h2 class="text-lg font-semibold text-gray-900 mb-4">Order Items</h2>
            <div class="overflow-x-auto">
                <table class="min-w-full text-sm" class="w-full">
                    <th class="px-4 py-3 text-left font-semibold"ead class="bg-gray-100 text-xs uppercase text-gray-600" class=" border-b">
                        <tr class="hover:bg-gray-50 transition">
                            @foreach(['Product','Color','Age Group','Qty','Price','Total'] as $h)
                                <th class="px-4 py-3 text-left font-semibold" class="px-4 py-3 text-xs font-medium text-gray-500 uppercase {{ in_array($h,['Qty','Price','Total']) ? 'text-right' : 'text-left' }}">
                                    {{ $h }}
                                </th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        @foreach($payment->items as $item)
                        <tr class="hover:bg-gray-50 transition" class="hover:">
                            <td class="px-4 py-3" class="px-4 py-3 text-sm text-gray-900">{{ $item->product_name ?? '—' }}</td>
                            <td class="px-4 py-3" class="px-4 py-3 text-sm text-gray-600">{{ $item->color_name ?? '—' }}</td>
                            <td class="px-4 py-3" class="px-4 py-3 text-sm text-gray-600">{{ $item->age_group ?? '—' }}</td>
                            <td class="px-4 py-3" class="px-4 py-3 text-sm text-gray-900 text-right">{{ $item->quantity ?? 0 }}</td>
                            <td class="px-4 py-3" class="px-4 py-3 text-sm text-gray-900 text-right">₹{{ $item->price_per_unit ?? 0 }}</td>
                            <td class="px-4 py-3" class="px-4 py-3 text-sm font-medium text-gray-900 text-right">₹{{ $item->total_price ?? 0 }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            
            <div class="mt-6 pt-6 border-t">
                <div class="max-w-md ml-auto space-y-2 text-sm">
                    <div class="flex justify-between"><span class="text-gray-600">Subtotal</span><span class="font-medium">₹{{ $payment->subtotal ?? 0 }}</span></div>
                    @if(($payment->total_discount ?? 0) > 0)
                    <div class="flex justify-between text-green-600"><span>Discount</span><span class="font-medium">₹{{ $payment->total_discount }}</span></div>
                    @endif
                    @if(($payment->delivery_charges ?? 0) > 0)
                    <div class="flex justify-between"><span class="text-gray-600">Delivery Charges</span><span class="font-medium">₹{{ $payment->delivery_charges }}</span></div>
                    @endif
                    <div class="flex justify-between text-base font-semibold pt-2 border-t">
                        <span>Total</span><span>₹{{ $payment->amount ?? 0 }}</span>
                    </div>
                </div>
            </div>
        </div>
        @endif

        
        <div class="grid lg:grid-cols-2 gap-6">
            @if($payment->shipping_address ?? false)
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 rounded-lg border border-gray-200 shadow-sm p-6">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">Shipping Address</h2>
                <div class="text-sm text-gray-700 space-y-1">
                    <p class="font-medium">{{ $payment->shipping_nickname ?? '' }}</p>
                    <p>{{ $payment->shipping_house_street ?? '' }}</p>
                    <p>{{ $payment->shipping_city ?? '' }}</p>
                    <p>{{ $payment->shipping_district ?? '' }}, {{ $payment->shipping_state ?? '' }}</p>
                    <p>{{ $payment->shipping_zip ?? '' }}</p>
                </div>
            </div>
            @endif
            @if($payment->billing_address ?? false)
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 rounded-lg border border-gray-200 shadow-sm p-6">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">Billing Address</h2>
                <div class="text-sm text-gray-700 space-y-1">
                    <p class="font-medium">{{ $payment->billing_nickname ?? '' }}</p>
                    <p>{{ $payment->billing_house_street ?? '' }}</p>
                    <p>{{ $payment->billing_city ?? '' }}</p>
                    <p>{{ $payment->billing_district ?? '' }}, {{ $payment->billing_state ?? '' }}</p>
                    <p>{{ $payment->billing_zip ?? '' }}</p>
                </div>
            </div>
            @endif
        </div>

        @if($payment->invoice_number ?? false)
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 rounded-lg border border-gray-200 shadow-sm p-6">
            <h2 class="text-lg font-semibold text-gray-900 mb-4">Invoice Details</h2>
            <div class="grid md:grid-cols-3 gap-6 text-sm">
                <div><p class="text-xs text-gray-500 uppercase mb-1">Invoice Number</p><p class="font-medium text-gray-900">{{ $payment->invoice_number }}</p></div>
                <div><p class="text-xs text-gray-500 uppercase mb-1">Invoice Date</p><p class="font-medium text-gray-900">{{ $payment->invoice_date ? \Carbon\Carbon::parse($payment->invoice_date)->format('d M Y') : '—' }}</p></div>
                <div><p class="text-xs text-gray-500 uppercase mb-1">Status</p><p class="font-medium text-gray-900">{{ $payment->invoice_status ?? '—' }}</p></div>
            </div>
        </div>
        @endif

     
        @if($payment->gateway_payment_id ?? false)
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 rounded-lg border border-gray-200 shadow-sm p-6">
            <h2 class="text-lg font-semibold text-gray-900 mb-4">Gateway Response</h2>
            <div class="grid md:grid-cols-3 gap-6 text-sm">
                <div><p class="text-xs text-gray-500 uppercase mb-1">Payment ID</p><p class="font-medium text-gray-900">{{ $payment->gateway_payment_id }}</p></div>
                <div><p class="text-xs text-gray-500 uppercase mb-1">Transaction Ref</p><p class="font-medium text-gray-900">{{ $payment->gateway_txn_ref ?? '—' }}</p></div>
                <div><p class="text-xs text-gray-500 uppercase mb-1">Status</p><p class="font-medium text-green-600">{{ $payment->gateway_status ?? '—' }}</p></div>
                <div><p class="text-xs text-gray-500 uppercase mb-1">Amount Captured</p><p class="font-medium text-gray-900">₹{{ $payment->amount_captured ?? 0 }}</p></div>
                <div><p class="text-xs text-gray-500 uppercase mb-1">Amount Refunded</p><p class="font-medium text-gray-900">₹{{ $payment->amount_refunded ?? 0 }}</p></div>
                <div><p class="text-xs text-gray-500 uppercase mb-1">Fee Amount</p><p class="font-medium text-gray-900">₹{{ $payment->fee_amount ?? 0 }}</p></div>
            </div>
        </div>
        @endif

    </div>
    @endif

</div>
</div>
@endsection