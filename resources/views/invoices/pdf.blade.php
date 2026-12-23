<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Invoice {{ $invoice->invoice_number }}</title>

    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
            color: #333;
            line-height: 1.5;
        }

        .header {
            width: 100%;
            margin-bottom: 30px;
        }

        .title {
            font-size: 28px;
            font-weight: bold;
            color: #1e293b;
        }

        .invoice-number {
            color: #64748b;
            font-size: 13px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        .details td {
            width: 50%;
            vertical-align: top;
            padding: 8px 0;
        }

        .items th {
            background: #1e293b;
            color: white;
            padding: 10px;
            text-align: left;
        }

        .items td {
            padding: 10px;
            border-bottom: 1px solid #ddd;
        }

        .text-right {
            text-align: right !important;
        }

        .totals {
            width: 45%;
            margin-left: auto;
            margin-top: 20px;
        }

        .totals td {
            padding: 7px;
            border-bottom: 1px solid #eee;
        }

        .grand-total {
            font-size: 16px;
            font-weight: bold;
            color: #0f172a;
        }

        .footer {
            margin-top: 50px;
            text-align: center;
            color: #64748b;
            font-size: 10px;
        }
    </style>
</head>

<body>

    <table class="header">
        <tr>
            <td>
                <div class="title">INVOICE</div>
                <div class="invoice-number">
                    {{ $invoice->invoice_number }}
                </div>
            </td>

            <td class="text-right">
                <strong>{{ $merchant->name }}</strong><br>
                Invoice Date:
                {{ optional($invoice->issued_at)->format('d M Y') ?? '-' }}
                <br>
                Due Date:
                {{ optional($invoice->due_at)->format('d M Y') ?? '-' }}
            </td>
        </tr>
    </table>

    <hr>

    <table class="details">
        <tr>
            <td>
                <strong>Bill To:</strong><br>
                {{ $invoice->customer->name ?? 'Customer' }}<br>
                {{ $invoice->customer->email ?? '' }}<br>
                {{ $invoice->customer->phone ?? '' }}
            </td>

            <td>
                <strong>Invoice Details:</strong><br>
                Billing Period:<br>
                {{ $invoice->billing_period_start->format('d M Y') }}
                -
                {{ $invoice->billing_period_end->format('d M Y') }}
                <br>
                Status: {{ ucfirst($invoice->status) }}
            </td>
        </tr>
    </table>

    <br>

    <table class="items">
        <thead>
            <tr>
                <th>Description</th>
                <th>Type</th>
                <th class="text-right">Quantity</th>
                <th class="text-right">Unit Price</th>
                <th class="text-right">Amount</th>
            </tr>
        </thead>

        <tbody>
            @forelse($invoice->items as $item)
                <tr>
                    <td>{{ $item->description }}</td>
                    <td>{{ ucfirst(str_replace('_', ' ', $item->item_type)) }}</td>
                    <td class="text-right">{{ number_format((float) $item->quantity, 2) }}</td>
                    <td class="text-right">
                        {{ $invoice->currency }}
                        {{ number_format((float) $item->unit_price, 2) }}
                    </td>
                    <td class="text-right">
                        {{ $invoice->currency }}
                        {{ number_format((float) $item->amount, 2) }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-right">
                        No invoice items available.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <table class="totals">
        <tr>
            <td>Base Amount</td>
            <td class="text-right">
                {{ number_format((float) $invoice->base_amount, 2) }}
            </td>
        </tr>

        <tr>
            <td>Overage Amount</td>
            <td class="text-right">
                {{ number_format((float) $invoice->overage_amount, 2) }}
            </td>
        </tr>

        <tr>
            <td>Proration Amount</td>
            <td class="text-right">
                {{ number_format((float) $invoice->proration_amount, 2) }}
            </td>
        </tr>

        <tr>
            <td>Subtotal</td>
            <td class="text-right">
                {{ number_format((float) $invoice->subtotal, 2) }}
            </td>
        </tr>

        <tr>
            <td>Tax</td>
            <td class="text-right">
                {{ number_format((float) $invoice->tax_amount, 2) }}
            </td>
        </tr>

        <tr class="grand-total">
            <td>Total</td>
            <td class="text-right">
                {{ $invoice->currency }}
                {{ number_format((float) $invoice->total_amount, 2) }}
            </td>
        </tr>
    </table>

    <div class="footer">
        Thank you for your business!
    </div>

</body>
</html>
