{{-- ══════════════════════════════════════════════════════════════
    resources/views/admin/dashboard/orders/bulk.blade.php
══════════════════════════════════════════════════════════════ --}}
@extends('admin.layouts.app')
@section('title', 'Bulk Orders')

@section('content')
<div class="flex-1 overflow-y-auto p-4 ">
<div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 rounded-xl shadow-sm border border-gray-200 flex flex-col gap-5">

    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3">
        <h2 class="text-lg sm:text-xl font-semibold text-gray-700">Bulk Orders</h2>
        <form method="GET" action="{{ route('admin.orders.bulk') }}" id="bulkFilter">
            <select class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:border-[#86b7fe] focus:ring-2 focus:ring-[#0d6efd40]" name="status" onchange="document.getElementById('bulkFilter').submit()"
                    class="px-3 py-2 border border-gray-300 focus:outline-none focus:ring-1
                           focus:ring-primary-500 text-sm rounded-md shadow-sm text-gray-600">
                <option value="all"        {{ ($filters['status'] ?? 'all') === 'all'        ? 'selected':'' }}>All Statuses</option>
                <option value="Pending"    {{ ($filters['status'] ?? '') === 'Pending'    ? 'selected':'' }}>Pending</option>
                <option value="Processing" {{ ($filters['status'] ?? '') === 'Processing' ? 'selected':'' }}>Processing</option>
                <option value="Completed"  {{ ($filters['status'] ?? '') === 'Completed'  ? 'selected':'' }}>Completed</option>
                <option value="Cancelled"  {{ ($filters['status'] ?? '') === 'Cancelled'  ? 'selected':'' }}>Cancelled</option>
            </select>
        </form>
    </div>

    @if(session('success'))
        <div class="px-4 py-2 bg-green-50 border border-green-200 text-green-700 text-sm rounded-lg">
            {{ session('success') }}
        </div>
    @endif

    <div class="overflow-x-auto rounded-lg border border-gray-200">
        <table class="min-w-full text-sm" class="min-w-full divide-y divide-gray-100">
            <th class="px-4 py-3 text-left font-semibold"ead class="bg-gray-100 text-xs uppercase text-gray-600" class="">
                <tr class="hover:bg-gray-50 transition">
                    @foreach(['Sr No.','Order ID','Created At','Customer','Products','Status','Action'] as $h)
                        <th class="px-4 py-3 text-left font-semibold" class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider whitespace-nowrap">
                            {{ $h }}
                        </th>
                    @endforeach
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-100">
                @forelse($bulkOrders as $i => $order)
                @php
                    $s = strtolower($order->status ?? '');
                    $sc = match($s) {
                        'processing' => 'bg-blue-100 text-blue-800',
                        'completed'  => 'bg-green-100 text-green-800',
                        'pending'    => 'bg-yellow-100 text-yellow-800',
                        'cancelled'  => 'bg-red-100 text-red-800',
                        default      => 'bg-gray-100 text-gray-800',
                    };
                @endphp
                <tr class="hover:bg-gray-50 transition" class="hover: transition duration-150">
                    <td class="px-4 py-3" class="px-4 py-3 text-sm text-gray-600 whitespace-nowrap">{{ $bulkOrders->firstItem() + $i }}</td>
                    <td class="px-4 py-3" class="px-4 py-3 text-sm text-gray-700 whitespace-nowrap font-mono">{{ $order->bulk_order_id ?? $order->id }}</td>
                    <td class="px-4 py-3" class="px-4 py-3 text-sm text-gray-600 whitespace-nowrap">
                        {{ \Carbon\Carbon::parse($order->created_at)->format('d M Y, h:i A') }}
                    </td>
                    <td class="px-4 py-3" class="px-4 py-3 text-sm text-gray-700 whitespace-nowrap">
                        {{ $order->contact_name ?? '—' }}<br>
                        <span class="text-xs text-gray-500">{{ $order->contact_phone ?? '' }}</span>
                    </td>
                    <td class="px-4 py-3" class="px-4 py-3 text-sm text-gray-700 whitespace-nowrap">
                        {{ $order->items_count ?? 0 }} item(s)
                    </td>
                    <td class="px-4 py-3" class="px-4 py-3 whitespace-nowrap">
                        <span class="px-2 py-1 text-xs font-medium rounded-full {{ $sc }}">
                            {{ $order->status ?? '—' }}
                        </span>
                    </td>
                    <td class="px-4 py-3" class="px-4 py-3 whitespace-nowrap relative" x-data="{ open: false }">
                        <button class="px-4 py-2 rounded-md text-sm font-medium transition shadow-sm" @click="open = !open" @click.outside="open = false"
                                class="flex items-center justify-center w-6 h-6 rounded-full hover:bg-gray-100 transition">
                            <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 5v.01M12 12v.01M12 19v.01"/>
                            </svg>
                        </button>
                        <div x-show="open" x-cloak
                             class="absolute right-0 w-36 bg-white rounded-md shadow-lg z-10 border border-gray-200">
                            <div class="flex flex-col gap-1 w-full py-2">
                                <a href="{{ route('admin.orders.bulk-show', $order->id) }}"
                                   class="flex items-center gap-2 px-4 py-1.5 hover: text-sm text-gray-600">
                                    <svg class="w-4 h-4 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                              d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    </svg>
                                    View
                                </a>
                                <form method="POST"
                                      action="{{ route('admin.orders.bulk-destroy', $order->id) }}"
                                      onsubmit="return confirm('Delete this bulk order?')">
                                    @csrf @method('DELETE')
                                    <button class="px-4 py-2 rounded-md text-sm font-medium transition shadow-sm" type="submit"
                                            class="flex items-center gap-2 px-4 py-1.5 hover: text-sm text-gray-600 w-full text-left">
                                        <svg class="w-4 h-4 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                  d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                        </svg>
                                        Delete
                                    </button>
                                </form>
                            </div>
                        </div>
                    </td>
                </tr>
                @empty
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-4 py-3" colspan="7" class="px-4 py-6 text-center text-sm text-gray-500">No bulk orders found</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($bulkOrders->hasPages())
    <div class="flex justify-end items-center gap-2">
        <a href="{{ $bulkOrders->previousPageUrl() }}"
           class="px-4 py-2 text-sm text-gray-600 bg-gray-100 rounded-md hover:bg-gray-200
                  {{ $bulkOrders->onFirstPage() ? 'opacity-50 pointer-events-none' : '' }}">Previous</a>
        <div class="flex gap-1">
            @foreach($bulkOrders->getUrlRange(1, $bulkOrders->lastPage()) as $page => $url)
                <a href="{{ $url }}"
                   class="px-3 py-1 text-sm rounded-md {{ $bulkOrders->currentPage() === $page ? 'bg-yellow-200 text-yellow-800 font-medium' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }}">
                    {{ $page }}
                </a>
            @endforeach
        </div>
        <a href="{{ $bulkOrders->nextPageUrl() }}"
           class="px-4 py-2 text-sm text-gray-600 bg-gray-100 rounded-md hover:bg-gray-200
                  {{ !$bulkOrders->hasMorePages() ? 'opacity-50 pointer-events-none' : '' }}">Next</a>
    </div>
    @endif

</div>
</div>
@endsection