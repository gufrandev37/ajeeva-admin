{{-- ══════════════════════════════════════════════════════════════
    resources/views/admin/dashboard/purchases/index.blade.php
    (Purchase List — List.jsx)
══════════════════════════════════════════════════════════════ --}}
@extends('admin.layouts.app')
@section('title', 'Purchase List')

@section('content')
<div class="flex-1 overflow-y-auto p-4 ">
<div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 rounded-xl shadow-sm border border-gray-200">

    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-6 gap-3">
        <h2 class="text-lg sm:text-xl font-semibold text-gray-700">Purchase List</h2>
        <form method="GET" action="{{ route('admin.purchases.index') }}" id="purchaseFilter">
            <select class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:border-[#86b7fe] focus:ring-2 focus:ring-[#0d6efd40]" name="status" onchange="document.getElementById('purchaseFilter').submit()"
                    class="px-3 py-2 border border-gray-300 focus:outline-none focus:ring-1
                           focus:ring-primary-500 text-sm rounded-md shadow-sm text-gray-600">
                <option value="all"       {{ ($filters['status'] ?? 'all') === 'all'       ? 'selected':'' }}>All Purchase Statuses</option>
                <option value="Ordered"   {{ ($filters['status'] ?? '') === 'Ordered'   ? 'selected':'' }}>Ordered</option>
                <option value="Received"  {{ ($filters['status'] ?? '') === 'Received'  ? 'selected':'' }}>Received</option>
                <option value="Cancelled" {{ ($filters['status'] ?? '') === 'Cancelled' ? 'selected':'' }}>Cancelled</option>
            </select>
        </form>
    </div>

    <div class="overflow-x-auto rounded-lg border border-gray-200">
        <table class="min-w-full text-sm" class="min-w-full divide-y divide-gray-100">
            <th class="px-4 py-3 text-left font-semibold"ead class="bg-gray-100 text-xs uppercase text-gray-600" class="">
                <tr class="hover:bg-gray-50 transition">
                    @foreach(['Sr No.','ID','Order By','Items','Purchase Status','Date','Total','Payment Method','Payment Status','Action'] as $h)
                        <th class="px-4 py-3 text-left font-semibold" class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider whitespace-nowrap">
                            {{ $h }}
                        </th>
                    @endforeach
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-100">
                @forelse($purchases as $i => $p)
                @php
                    $psc = match($p->purchase_status ?? '') {
                        'Ordered'   => 'bg-blue-100 text-blue-800',
                        'Received'  => 'bg-green-100 text-green-800',
                        'Cancelled' => 'bg-red-100 text-red-800',
                        default     => 'bg-gray-100 text-gray-800',
                    };
                    $pmsc = match($p->payment_status ?? '') {
                        'Paid'     => 'bg-green-100 text-green-800',
                        'Pending'  => 'bg-yellow-100 text-yellow-800',
                        'Refunded' => 'bg-red-100 text-red-800',
                        default    => 'bg-gray-100 text-gray-800',
                    };
                @endphp
                <tr class="hover:bg-gray-50 transition" class="hover: transition duration-150">
                    <td class="px-4 py-3" class="px-4 py-3 text-sm text-gray-600 whitespace-nowrap">{{ $purchases->firstItem() + $i }}</td>
                    <td class="px-4 py-3" class="px-4 py-3 text-sm font-medium text-gray-800 whitespace-nowrap">{{ $p->purchase_id ?? $p->id }}</td>
                    <td class="px-4 py-3" class="px-4 py-3 text-sm text-gray-600 whitespace-nowrap">{{ $p->order_by ?? '—' }}</td>
                    <td class="px-4 py-3" class="px-4 py-3 text-sm text-gray-600 whitespace-nowrap">{{ $p->items_count ?? 0 }}</td>
                    <td class="px-4 py-3" class="px-4 py-3 whitespace-nowrap">
                        <span class="px-2 py-1 text-xs font-medium rounded-full {{ $psc }}">{{ $p->purchase_status ?? '—' }}</span>
                    </td>
                    <td class="px-4 py-3" class="px-4 py-3 text-sm text-gray-600 whitespace-nowrap">
                        {{ $p->purchase_date ? \Carbon\Carbon::parse($p->purchase_date)->format('d M Y') : '—' }}
                    </td>
                    <td class="px-4 py-3" class="px-4 py-3 text-sm text-gray-600 whitespace-nowrap">₹{{ number_format($p->total ?? 0, 2) }}</td>
                    <td class="px-4 py-3" class="px-4 py-3 text-sm text-gray-600 whitespace-nowrap">{{ $p->payment_method ?? '—' }}</td>
                    <td class="px-4 py-3" class="px-4 py-3 whitespace-nowrap">
                        <span class="px-2 py-1 text-xs font-medium rounded-full {{ $pmsc }}">{{ $p->payment_status ?? '—' }}</span>
                    </td>
                    <td class="px-4 py-3" class="px-4 py-3 whitespace-nowrap relative" x-data="{ open: false }">
                        <button class="px-4 py-2 rounded-md text-sm font-medium transition shadow-sm" @click="open = !open" @click.outside="open = false"
                                class="flex items-center justify-center w-6 h-6 rounded-full hover:bg-gray-100 transition">
                            <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 5v.01M12 12v.01M12 19v.01"/>
                            </svg>
                        </button>
                        <div x-show="open" x-cloak class="absolute right-0 mt-2 w-36 bg-white rounded-md shadow-lg z-10 border border-gray-200">
                            <div class="py-1">
                                <a href="{{ route('admin.purchases.show', $p->id) }}"
                                   class="flex items-center gap-2 px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                    <svg class="w-4 h-4 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    </svg> View
                                </a>
                                <a href="{{ route('admin.purchases.edit', $p->id) }}"
                                   class="flex items-center gap-2 px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                    <svg class="w-4 h-4 text-yellow-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                              d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                    </svg> Edit
                                </a>
                                <form method="POST" action="{{ route('admin.purchases.destroy', $p->id) }}"
                                      onsubmit="return confirm('Delete?')">
                                    @csrf @method('DELETE')
                                    <button class="px-4 py-2 rounded-md text-sm font-medium transition shadow-sm" type="submit" class="flex items-center gap-2 px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 w-full text-left">
                                        <svg class="w-4 h-4 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                  d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                        </svg> Delete
                                    </button>
                                </form>
                            </div>
                        </div>
                    </td>
                </tr>
                @empty
                <tr class="hover:bg-gray-50 transition"><td class="px-4 py-3" colspan="10" class="px-4 py-6 text-center text-sm text-gray-500">No purchase orders found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($purchases->hasPages())
    <div class="flex justify-end items-center mt-6 gap-2">
        <a href="{{ $purchases->previousPageUrl() }}"
           class="px-4 py-2 text-sm text-gray-700 bg-gray-200 rounded-md hover:bg-gray-300 {{ $purchases->onFirstPage() ? 'opacity-50 pointer-events-none':'' }}">Previous</a>
        <div class="flex gap-1">
            @foreach($purchases->getUrlRange(1,$purchases->lastPage()) as $page => $url)
                <a href="{{ $url }}" class="px-3 py-1 text-sm rounded-md {{ $purchases->currentPage()===$page ? 'bg-yellow-200 text-yellow-800 font-medium':'bg-gray-200 text-gray-700 hover:bg-gray-300' }}">{{ $page }}</a>
            @endforeach
        </div>
        <a href="{{ $purchases->nextPageUrl() }}"
           class="px-4 py-2 text-sm text-gray-700 bg-gray-200 rounded-md hover:bg-gray-300 {{ !$purchases->hasMorePages() ? 'opacity-50 pointer-events-none':'' }}">Next</a>
    </div>
    @endif

</div>
</div>
@endsection