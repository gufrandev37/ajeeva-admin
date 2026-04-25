{{-- ══════════════════════════════════════════════════════════════
    resources/views/admin/dashboard/loyalty/transactions.blade.php
══════════════════════════════════════════════════════════════ --}}
@extends('admin.layouts.app')
@section('title', 'Customer Transactions')

@section('content')
<div class=" flex-1 overflow-y-auto p-4">
<div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 rounded-xl shadow-sm border border-gray-300">

    <div class="flex items-center justify-between mb-6">
        <h2 class="text-lg sm:text-xl font-semibold text-gray-700">
            Transactions — {{ $customerId }}
        </h2>
        <a href="{{ route('admin.loyalty.index') }}"
           class="px-3 py-1 text-sm border border-gray-300 rounded hover:">
            ← Back
        </a>
    </div>

    <div class="overflow-x-auto rounded-lg border border-gray-300">
        <table class="min-w-full text-sm" class="min-w-full divide-y divide-gray-300">
            <th class="px-4 py-3 text-left font-semibold"ead class="bg-gray-100 text-xs uppercase text-gray-600" class="">
                <tr class="hover:bg-gray-50 transition">
                    @foreach(['Sr No.','Transaction ID','Type','Points','Expiry Date','Transaction For','Remarks'] as $h)
                        <th class="px-4 py-3 text-left font-semibold" class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase whitespace-nowrap">{{ $h }}</th>
                    @endforeach
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-300">
                @forelse($transactions as $i => $txn)
                <tr class="hover:bg-gray-50 transition" class="hover: transition duration-150">
                    <td class="px-4 py-3" class="px-4 py-3 text-sm text-gray-600 whitespace-nowrap">{{ $i + 1 }}</td>
                    <td class="px-4 py-3" class="px-4 py-3 text-sm font-medium text-gray-800 whitespace-nowrap">{{ $txn->transaction_id ?? $txn->id }}</td>
                    <td class="px-4 py-3" class="px-4 py-3 text-sm text-gray-600 whitespace-nowrap">{{ $txn->type }}</td>
                    <td class="px-4 py-3" class="px-4 py-3 text-sm font-semibold text-yellow-700 whitespace-nowrap">{{ $txn->points }}</td>
                    <td class="px-4 py-3" class="px-4 py-3 text-sm text-gray-600 whitespace-nowrap">
                        {{ $txn->expiry_date ? \Carbon\Carbon::parse($txn->expiry_date)->format('d M Y') : '—' }}
                    </td>
                    <td class="px-4 py-3" class="px-4 py-3 text-sm text-gray-600 whitespace-nowrap">{{ $txn->transaction_for ?? '—' }}</td>
                    <td class="px-4 py-3" class="px-4 py-3 text-sm text-gray-600">{{ $txn->remarks ?? '—' }}</td>
                </tr>
                @empty
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-4 py-3" colspan="7" class="px-4 py-6 text-center text-gray-500 text-sm">No transactions found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>
</div>
@endsection