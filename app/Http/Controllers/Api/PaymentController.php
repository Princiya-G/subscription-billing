<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class PaymentController extends Controller
{
    /**
     * List payments for an invoice.
     */
    public function index(Request $request, int $invoice)
    {
        $validated = $request->validate([
            'merchant_id' => [
                'required',
                'integer',
                'exists:merchants,id',
            ],
        ]);

        $invoiceRecord = Invoice::query()
            ->where('merchant_id', $validated['merchant_id'])
            ->findOrFail($invoice);

        $payments = $invoiceRecord->payments()
            ->latest('paid_at')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $payments,
            'total_paid' => $payments->sum('amount'),
            'invoice_total' => $invoiceRecord->total_amount,
            'balance_due' => max(
                0,
                round(
                    (float) $invoiceRecord->total_amount
                    - (float) $payments->sum('amount'),
                    2
                )
            ),
        ]);
    }

    /**
     * Record a payment against an invoice.
     */
    public function store(Request $request, int $invoice)
    {
        $validated = $request->validate([
            'merchant_id' => [
                'required',
                'integer',
                'exists:merchants,id',
            ],
            'amount' => [
                'required',
                'numeric',
                'min:0.01',
                'max:9999999999.99',
            ],
            'payment_method' => [
                'required',
                Rule::in([
                    'cash',
                    'bank_transfer',
                    'upi',
                    'card',
                    'cheque',
                    'other',
                ]),
            ],
            'transaction_reference' => [
                'nullable',
                'string',
                'max:100',
            ],
            'notes' => [
                'nullable',
                'string',
                'max:2000',
            ],
            'paid_at' => [
                'nullable',
                'date',
            ],
        ]);

        $payment = DB::transaction(function () use (
            $validated,
            $invoice
        ) {
            $invoiceRecord = Invoice::query()
                ->where('merchant_id', $validated['merchant_id'])
                ->lockForUpdate()
                ->findOrFail($invoice);

            if (in_array($invoiceRecord->status, ['draft', 'cancelled'])) {
                throw ValidationException::withMessages([
                    'invoice' => 'Payments are not allowed for draft or cancelled invoices.',
                ]);
            }

            $amountCents = (int) round(
                (float) $validated['amount'] * 100
            );

            $invoiceTotalCents = (int) round(
                (float) $invoiceRecord->total_amount * 100
            );

            $paidCents = (int) round(
                (float) $invoiceRecord->payments()->sum('amount') * 100
            );

            $balanceCents = $invoiceTotalCents - $paidCents;

            if ($amountCents > $balanceCents) {
                throw ValidationException::withMessages([
                    'amount' => 'Payment exceeds the remaining invoice balance.',
                ]);
            }

            $payment = $invoiceRecord->payments()->create([
                'amount' => number_format($amountCents / 100, 2, '.', ''),
                'payment_method' => $validated['payment_method'],
                'transaction_reference' =>
                    $validated['transaction_reference'] ?? null,
                'notes' => $validated['notes'] ?? null,
                'paid_at' => $validated['paid_at'] ?? now(),
            ]);

            $newPaidCents = $paidCents + $amountCents;

            if ($newPaidCents >= $invoiceTotalCents) {
                $invoiceRecord->update([
                    'status' => 'paid',
                    'paid_at' => $payment->paid_at,
                ]);
            }

            return $payment;
        });

        $payment->load('invoice');

        return response()->json([
            'success' => true,
            'message' => 'Payment recorded successfully.',
            'data' => $payment,
        ], 201);
    }
}
