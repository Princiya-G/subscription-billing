<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\Merchant;
use Barryvdh\DomPDF\Facade\Pdf;

class InvoicePdfController extends Controller
{
    public function download(Merchant $merchant, int $invoice)
    {
        $invoiceRecord = Invoice::query()
            ->where('merchant_id', $merchant->id)
            ->with([
                'customer',
                'subscription',
                'items',
            ])
            ->findOrFail($invoice);

        $pdf = Pdf::loadView('invoices.pdf', [
            'invoice' => $invoiceRecord,
            'merchant' => $merchant,
        ]);

        $pdf->setPaper('a4', 'portrait');

        return $pdf->download(
            $invoiceRecord->invoice_number . '.pdf'
        );
    }
}
