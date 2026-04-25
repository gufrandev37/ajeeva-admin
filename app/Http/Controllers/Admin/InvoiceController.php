<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class InvoiceController extends Controller
{
    // =========================
    // LIST PAGE
    // =========================
    public function index()
    {
        $invoices = Invoice::with('user')
            ->latest()
            ->paginate(10);

        return view('admin.dashboard.invoices.index', compact('invoices'));
    }

    // =========================
    // VIEW (MODAL + PRINT)
    // =========================
    public function view($id)
    {
        $invoice = Invoice::with('user')->findOrFail($id);

        return view('admin.dashboard.invoices.show', compact('invoice'));
    }

    // =========================
    // EXPORT CSV
    // =========================
    public function export()
    {
        $fileName = 'invoices.csv';

        $invoices = Invoice::with('user')->get();

        $headers = [
            "Content-Type" => "text/csv",
            "Content-Disposition" => "attachment; filename=$fileName",
        ];

        $callback = function () use ($invoices) {

            $file = fopen('php://output', 'w');

            // CSV HEADER
            fputcsv($file, [
                'Invoice ID',
                'Customer Name',
                'Email',
                'Total',
                'Payment Method',
                'Status',
                'Date'
            ]);

            // DATA
            foreach ($invoices as $invoice) {
                fputcsv($file, [
                    $invoice->invoice_id,
                    $invoice->user->name ?? '',
                    $invoice->user->email ?? '',
                    $invoice->total_amount,
                    strtoupper($invoice->payment_method),
                    ucfirst($invoice->status),
                    $invoice->invoice_date,
                ]);
            }

            fclose($file);
        };

        return new StreamedResponse($callback, 200, $headers);
    }
}