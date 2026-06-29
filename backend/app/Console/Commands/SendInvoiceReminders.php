<?php

namespace App\Console\Commands;

use App\Models\Invoice;
use App\Services\InvoiceService;
use App\Services\ReminderService;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Carbon;

#[Signature('invoices:remind')]
#[Description('Send due-date reminders (H-3 before, H+1 after) and apply late fees')]
class SendInvoiceReminders extends Command
{
    public function handle(ReminderService $reminders, InvoiceService $invoices): int
    {
        $today = Carbon::today();
        $sent = 0;

        // H-3: reminders before due date.
        $beforeTarget = $today->copy()->addDays(3)->toDateString();
        Invoice::query()
            ->with('contract.room')
            ->whereIn('status', [Invoice::STATUS_UNPAID, Invoice::STATUS_PARTIAL])
            ->whereDate('due_date', $beforeTarget)
            ->each(function (Invoice $invoice) use ($reminders, &$sent) {
                $reminders->remind($invoice, 'before');
                $sent++;
            });

        // H+1: reminders after due date + apply late fee.
        $afterTarget = $today->copy()->subDay()->toDateString();
        Invoice::query()
            ->with('contract.room')
            ->whereIn('status', [Invoice::STATUS_UNPAID, Invoice::STATUS_PARTIAL, Invoice::STATUS_OVERDUE])
            ->whereDate('due_date', $afterTarget)
            ->each(function (Invoice $invoice) use ($reminders, $invoices, &$sent) {
                $invoices->applyLateFee($invoice);
                $reminders->remind($invoice->fresh('contract.room'), 'after');
                $sent++;
            });

        $this->info("Sent {$sent} reminder(s).");

        return self::SUCCESS;
    }
}
