<style>
@media print {

    body {
        margin: 0;
        font-family: Arial, sans-serif;
    }

    button {
        display: none !important;
    }

    .print-container {
        width: 100%;
        padding: 30px;
        line-height: 1.6;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 15px;
    }

    table, th, td {
        border: 1px solid #ddd;
    }

    th {
        background: #f5f5f5;
        font-weight: bold;
    }

    th, td {
        padding: 12px;
        font-size: 13px;
    }
}
</style>

<div class="print-container">

    {{-- HEADER --}}
    <div style="display:flex; justify-content:space-between; border-bottom:2px solid #000; padding-bottom:12px;">

        {{-- BRAND --}}
        <div>
            <h2 style="font-size:24px; font-weight:bold; margin:0;">
                Ajeeva Jewellery
            </h2>
            <p style="margin:4px 0; color:#555;">Noida, Delhi, India</p>
            <p style="margin:4px 0; color:#555;">Email: ajeevajewellery@gmail.com</p>
        </div>

        {{-- INVOICE --}}
        <div style="text-align:right;">
            <h2 style="margin:0; font-size:20px;">TAX INVOICE</h2>

            <p style="margin:5px 0; font-weight:bold;">
                {{ strtoupper($invoice->status ?? 'pending') }}
            </p>

            <button onclick="window.print()"
                class="no-print"
                style="padding:6px 12px; border:1px solid #ccc; font-size:12px; cursor:pointer;">
                Print
            </button>
        </div>
    </div>

    {{-- INFO --}}
    <div style="display:flex; justify-content:space-between; gap:40px; border-bottom:1px solid #ddd; padding:18px 0;">

        <div>
            <p style="margin:4px 0;"><strong>Invoice #:</strong> {{ $invoice->invoice_id }}</p>
            <p style="margin:4px 0;"><strong>Invoice Date:</strong> {{ $invoice->formatted_date }}</p>
            <p style="margin:4px 0;"><strong>Due Date:</strong> {{ $invoice->formatted_date }}</p>
        </div>

        <div>
            <p style="margin:4px 0;"><strong>Status:</strong> {{ ucfirst($invoice->status ?? 'pending') }}</p>
            <p style="margin:4px 0;"><strong>Payment:</strong> {{ strtoupper($invoice->payment_method ?? '-') }}</p>
        </div>

    </div>

    {{-- BILL / SHIP --}}
    <div style="display:flex; justify-content:space-between; gap:40px; border-bottom:1px solid #ddd; padding:18px 0;">

        <div>
            <h3 style="margin-bottom:6px;">Bill To</h3>
            <p>{{ $invoice->user->name ?? 'Guest User' }}</p>
            <p style="color:#666;">{{ $invoice->user->email ?? '' }}</p>
        </div>

        <div>
            <h3 style="margin-bottom:6px;">Ship To</h3>
            <p>{{ $invoice->user->name ?? 'Guest User' }}</p>
        </div>

    </div>

    {{-- ITEM TABLE --}}
    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Jewellery Details</th>
                <th style="text-align:center;">Qty</th>
                <th style="text-align:right;">Rate</th>
                <th style="text-align:right;">Amount</th>
            </tr>
        </thead>

        <tbody>
            <tr>
                <td>1</td>
                <td>Gold Jewellery Item</td>
                <td style="text-align:center;">1</td>
                <td style="text-align:right;">₹{{ number_format($invoice->subtotal ?? 0, 2) }}</td>
                <td style="text-align:right;">₹{{ number_format($invoice->subtotal ?? 0, 2) }}</td>
            </tr>
        </tbody>
    </table>

    {{-- TERMS + TOTAL --}}
    <div style="display:flex; justify-content:space-between; gap:40px; margin-top:20px;">

        {{-- TERMS --}}
        <div style="width:55%;">
            <h3 style="margin-bottom:10px;">Terms & Conditions</h3>

            <ol style="margin-left:15px; color:#555; line-height:1.8;">
                <li>No refund allowed.</li>
                <li>Exchange within 3 days (original bill required).</li>
                <li>Damaged items not accepted.</li>
                <li>No exchange on discounted items.</li>
                <li>Subject to jurisdiction.</li>
            </ol>

            <p style="font-size:12px; margin-top:12px; color:#777;">
                This is a computer-generated invoice. No signature required.
            </p>
        </div>

        {{-- TOTAL BOX --}}
        <div style="width:35%; border:1px solid #ddd; padding:12px;">

            <div style="display:flex; justify-content:space-between;">
                <span>Sub Total</span>
                <span>₹{{ number_format($invoice->subtotal ?? 0, 2) }}</span>
            </div>

            <div style="display:flex; justify-content:space-between; color:green;">
                <span>Discount</span>
                <span>- ₹0.00</span>
            </div>

            <div style="display:flex; justify-content:space-between; font-weight:bold; font-size:16px; border-top:1px solid #ddd; padding-top:8px; margin-top:8px;">
                <span>Total</span>
                <span>{{ $invoice->formatted_total }}</span>
            </div>

            <div style="display:flex; justify-content:space-between; margin-top:6px;">
                <span>Payment</span>
                <span>{{ strtoupper($invoice->payment_method ?? '-') }}</span>
            </div>

        </div>

    </div>

</div>