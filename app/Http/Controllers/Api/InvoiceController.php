<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\InvoiceResource;
use App\Models\Invoice;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class InvoiceController extends Controller
{
    public function index(Request $request)
    {
        $validated = $request->validate([
            'merchant_id' => ['required', 'integer', 'exists:merchants,id'],
            'status' => [
                'nullable',
                Rule::in(['draft', 'issued', 'paid', 'overdue', 'cancelled']),
            ],
            'search' => ['nullable', 'string', 'max:100'],
            'per_page' => ['nullable', 'integer', 'min:1', 'max:100'],
        ]);

        $query = Invoice::query()
            ->where('merchant_id', $validated['merchant_id'])
            ->with(['customer', 'subscription', 'items'])
            ->latest();

        if (!empty($validated['status'])) {
            $query->where('status', $validated['status']);
        }

        if (!empty($validated['search'])) {
            $search = $validated['search'];

            $query->where(function ($q) use ($search) {
                $q->where('invoice_number', 'like', "%{$search}%")
                    ->orWhereHas('customer', function ($customerQuery) use ($search) {
                        $customerQuery->where('name', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%");
                    });
            });
        }

        $invoices = $query->paginate(
            $validated['per_page'] ?? 15
        );

        return InvoiceResource::collection($invoices);
    }

    public function show(Request $request, int $invoice)
    {
        $validated = $request->validate([
            'merchant_id' => ['required', 'integer', 'exists:merchants,id'],
        ]);

        $record = Invoice::query()
            ->where('merchant_id', $validated['merchant_id'])
            ->with([
                'customer',
                'subscription',
                'items',
            ])
            ->findOrFail($invoice);

        return new InvoiceResource($record);
    }
}
