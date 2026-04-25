@extends('admin.layouts.app')

@section('content')

<div class="flex-1 p-6 bg-gray-100 min-h-screen">

    <div class="bg-white rounded-xl shadow border p-6">

        {{-- HEADER --}}
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-xl font-semibold text-gray-700">
                Invoices
            </h2>

            <a href="{{ route('admin.invoices.export') }}"
               class="px-4 py-2 bg-green-600 text-white rounded-md text-sm hover:bg-green-700">
               Export to CSV
            </a>
        </div>

        {{-- TABLE --}}
        <div class="overflow-x-auto border rounded-lg">
            <table class="min-w-full text-sm">

                <thead class="bg-gray-100 text-xs uppercase text-gray-600">
                    <tr>
                        <th class="px-4 py-3 text-left">SR</th>
                        <th class="px-4 py-3 text-left">Invoice ID</th>
                        <th class="px-4 py-3 text-left">Customer</th>
                        <th class="px-4 py-3 text-left">Date</th>
                        <th class="px-4 py-3 text-left">Total</th>
                        <th class="px-4 py-3 text-left">Payment</th>
                        <th class="px-4 py-3 text-left">Status</th>
                        <th class="px-4 py-3 text-left">Action</th>
                    </tr>
                </thead>

                <tbody class="divide-y">

                    @forelse($invoices as $invoice)
                    <tr class="hover:bg-gray-50">

                        <td class="px-4 py-3">
                            {{ ($invoices->currentPage()-1)*$invoices->perPage()+$loop->iteration }}
                        </td>

                        <td class="px-4 py-3 font-medium">
                            {{ $invoice->invoice_id }}
                        </td>

                        <td class="px-4 py-3">
                            <div>
                                <p class="font-medium">
                                    {{ $invoice->user->name ?? 'N/A' }}
                                </p>
                                <p class="text-xs text-gray-500">
                                    {{ $invoice->user->email ?? '' }}
                                </p>
                            </div>
                        </td>

                        <td class="px-4 py-3">
                            {{ $invoice->formatted_date }}
                        </td>

                        <td class="px-4 py-3 font-medium">
                            {{ $invoice->formatted_total }}
                        </td>

                        <td class="px-4 py-3 uppercase">
                            {{ $invoice->payment_method }}
                        </td>

                        <td class="px-4 py-3">
                            @php
                                $color = match($invoice->status) {
                                    'paid' => 'green',
                                    'pending' => 'yellow',
                                    'failed' => 'red',
                                    'refunded' => 'blue',
                                    default => 'gray'
                                };
                            @endphp

                            <span class="px-2 py-1 text-xs rounded bg-{{ $color }}-100 text-{{ $color }}-700">
                                {{ ucfirst($invoice->status) }}
                            </span>
                        </td>

                        <td class="px-4 py-3 flex gap-3">

                            <button onclick="openInvoiceModal({{ $invoice->id }})"
                                class="p-2 rounded bg-gray-100 hover:bg-gray-200">
                                👁
                            </button>

                            <button onclick="printInvoice({{ $invoice->id }})"
                                class="p-2 rounded bg-gray-100 hover:bg-gray-200">
                                ⬇
                            </button>

                        </td>

                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center py-6 text-gray-500">
                            No invoices found
                        </td>
                    </tr>
                    @endforelse

                </tbody>

            </table>
        </div>

        {{-- PAGINATION --}}
        <div class="mt-6">
            {{ $invoices->links() }}
        </div>

    </div>
</div>

{{-- MODAL --}}
<div id="invoiceModal"
     class="fixed inset-0 bg-black/50 hidden items-center justify-center z-50">

    <div class="bg-white w-full max-w-3xl rounded-xl p-6 relative max-h-[90vh] overflow-y-auto">

        <button onclick="closeInvoiceModal()"
                class="absolute top-3 right-3 text-xl">
            ✕
        </button>

        <div id="invoiceContent">
            Loading...
        </div>

    </div>
</div>

{{-- SCRIPT --}}
<script>

function openInvoiceModal(id) {
    const modal = document.getElementById('invoiceModal');
    const content = document.getElementById('invoiceContent');

    modal.classList.remove('hidden');
    modal.classList.add('flex');

    content.innerHTML = "Loading...";

    fetch(`/admin/invoices/${id}/view`)
        .then(res => res.text())
        .then(html => content.innerHTML = html);
}

function closeInvoiceModal() {
    const modal = document.getElementById('invoiceModal');
    modal.classList.add('hidden');
    modal.classList.remove('flex');
}

function printInvoice(id) {
    window.open(`/admin/invoices/${id}/view`, '_blank');
}

</script>

@endsection