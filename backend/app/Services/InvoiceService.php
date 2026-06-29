<?php

namespace App\Services;

use App\Models\Invoice;
use App\Models\Setting;
use App\Models\TenantContract;
use Illuminate\Support\Carbon;

class InvoiceService
{
    /**
     * Generate a monthly invoice for a contract and period if one does not exist.
     */
    public function generateForContract(TenantContract $contract, Carbon $period): ?Invoice
    {
        $period = $period->copy()->startOfMonth();

        $exists = $contract->invoices()
            ->whereDate('period_month', $period->toDateString())
            ->exists();

        if ($exists) {
            return null;
        }

        $dueDay = (int) Setting::get('due_day_of_month', '5');
        $dueDate = $period->copy()->day(min($dueDay, $period->daysInMonth));

        return Invoice::query()->create([
            'contract_id' => $contract->id,
            'invoice_number' => $this->buildNumber($period, $contract->id),
            'period_month' => $period->toDateString(),
            'amount' => $contract->monthly_rent,
            'late_fee' => 0,
            'due_date' => $dueDate->toDateString(),
            'status' => Invoice::STATUS_UNPAID,
        ]);
    }

    /**
     * Generate invoices for every active contract for the given period.
     *
     * @return int Number of invoices created.
     */
    public function generateForAllActiveContracts(?Carbon $period = null): int
    {
        $period ??= Carbon::now();
        $created = 0;

        TenantContract::query()
            ->where('status', TenantContract::STATUS_ACTIVE)
            ->each(function (TenantContract $contract) use ($period, &$created) {
                if ($this->generateForContract($contract, $period) !== null) {
                    $created++;
                }
            });

        return $created;
    }

    /**
     * Apply the configured late fee to an overdue, unpaid invoice.
     */
    public function applyLateFee(Invoice $invoice): void
    {
        if (Setting::get('late_fee_enabled', '1') !== '1') {
            return;
        }

        if ($invoice->status === Invoice::STATUS_PAID) {
            return;
        }

        if (! $invoice->due_date->isPast()) {
            return;
        }

        $fee = (float) Setting::get('late_fee_amount', '0');

        $invoice->update([
            'late_fee' => $fee,
            'status' => Invoice::STATUS_OVERDUE,
        ]);
    }

    /**
     * Recalculate an invoice status based on its recorded payments.
     */
    public function refreshStatus(Invoice $invoice): void
    {
        $paid = $invoice->totalPaid();
        $due = $invoice->totalDue();

        if ($paid <= 0) {
            $status = $invoice->due_date->isPast() ? Invoice::STATUS_OVERDUE : Invoice::STATUS_UNPAID;
        } elseif ($paid >= $due) {
            $status = Invoice::STATUS_PAID;
        } else {
            $status = Invoice::STATUS_PARTIAL;
        }

        $invoice->update(['status' => $status]);
    }

    private function buildNumber(Carbon $period, int $contractId): string
    {
        return 'INV-'.$period->format('Ym').'-'.str_pad((string) $contractId, 4, '0', STR_PAD_LEFT);
    }
}
