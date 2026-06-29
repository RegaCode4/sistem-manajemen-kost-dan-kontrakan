<?php

namespace App\Services;

use App\Models\Invoice;
use App\Models\Payment;
use App\Models\TenantContract;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class PaymentService
{
    public function __construct(private InvoiceService $invoices) {}

    /**
     * Record a payment against an invoice and refresh both invoice and
     * contract payment status.
     *
     * @param  array<string, mixed>  $data
     */
    public function record(Invoice $invoice, array $data, ?User $verifier = null): Payment
    {
        return DB::transaction(function () use ($invoice, $data, $verifier) {
            $payment = $invoice->payments()->create([
                'amount' => $data['amount'],
                'paid_at' => $data['paid_at'],
                'method' => $data['method'],
                'proof' => $data['proof'] ?? null,
                'verified_by' => $data['verified_by'] ?? $verifier?->id,
            ]);

            $this->invoices->refreshStatus($invoice->fresh());
            $this->syncContractStatus($invoice->contract);

            return $payment;
        });
    }

    public function verify(Payment $payment, User $verifier): void
    {
        $payment->update(['verified_by' => $verifier->id]);
    }

    /**
     * Keep the contract's payment_status in sync with its outstanding invoices.
     */
    public function syncContractStatus(TenantContract $contract): void
    {
        $hasOverdue = $contract->invoices()
            ->where('status', Invoice::STATUS_OVERDUE)
            ->exists();

        $hasUnpaid = $contract->invoices()
            ->whereIn('status', [Invoice::STATUS_UNPAID, Invoice::STATUS_PARTIAL])
            ->exists();

        $status = match (true) {
            $hasOverdue => TenantContract::PAYMENT_OVERDUE,
            ! $hasUnpaid => TenantContract::PAYMENT_PAID_AHEAD,
            default => TenantContract::PAYMENT_CURRENT,
        };

        $contract->update(['payment_status' => $status]);
    }
}
