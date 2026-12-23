<?php

namespace App\Console\Commands;

use App\Models\Invoice;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class UpdateOverdueInvoices extends Command
{
    protected $signature = 'invoices:update-overdue';

    protected $description = 'Automatically update overdue invoices';

    public function handle(): int
    {
        $updated = 0;

        Invoice::query()
            ->whereIn('status', ['issued', 'overdue'])
            ->whereDate('due_at', '<', today())
            ->orderBy('id')
            ->chunkById(200, function ($invoices) use (&$updated) {

                foreach ($invoices as $invoice) {

                    DB::transaction(function () use ($invoice, &$updated) {

                        $lockedInvoice = Invoice::query()
                            ->lockForUpdate()
                            ->find($invoice->id);

                        if (
                            !$lockedInvoice ||
                            !in_array($lockedInvoice->status, ['issued', 'overdue'])
                        ) {
                            return;
                        }

                        $totalCents = (int) round(
                            (float) $lockedInvoice->total_amount * 100
                        );

                        $paidCents = (int) round(
                            (float) $lockedInvoice->payments()->sum('amount') * 100
                        );

                        if ($paidCents >= $totalCents) {
                            $lockedInvoice->update([
                                'status' => 'paid',
                            ]);

                            return;
                        }

                        if ($lockedInvoice->status !== 'overdue') {
                            $lockedInvoice->update([
                                'status' => 'overdue',
                            ]);

                            $updated++;
                        }
                    });
                }
            });

        $this->info("Overdue invoices updated: {$updated}");

        return self::SUCCESS;
    }
}
