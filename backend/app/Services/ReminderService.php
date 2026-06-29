<?php

namespace App\Services;

use App\Models\Invoice;
use App\Models\User;
use App\Notifications\InvoiceReminderNotification;
use Illuminate\Support\Facades\Notification;

class ReminderService
{
    public function __construct(private WhatsAppService $whatsapp) {}

    /**
     * Send a reminder for an invoice across all channels:
     * - email to the tenant (on-demand, if an email exists on file)
     * - WhatsApp to the tenant's phone (pluggable gateway)
     * - in-app (database) notification to all staff users
     */
    public function remind(Invoice $invoice, string $stage = 'before'): void
    {
        $invoice->loadMissing('contract.room');
        $notification = new InvoiceReminderNotification($invoice, $stage);

        $this->notifyStaff($notification);
        $this->emailTenant($invoice, $notification);
        $this->whatsappTenant($invoice, $notification);
    }

    private function notifyStaff(InvoiceReminderNotification $notification): void
    {
        $staff = User::query()->where('is_active', true)->get();

        if ($staff->isNotEmpty()) {
            Notification::send($staff, $notification);
        }
    }

    private function emailTenant(Invoice $invoice, InvoiceReminderNotification $notification): void
    {
        // Tenant email is not stored on the contract in this schema; emails are
        // sent to staff via notifyStaff(). When a tenant email is available
        // (e.g. via a linked booking), route on demand here.
        $email = $invoice->contract->booking_email ?? null;

        if ($email) {
            Notification::route('mail', $email)->notify($notification);
        }
    }

    private function whatsappTenant(Invoice $invoice, InvoiceReminderNotification $notification): void
    {
        $phone = $invoice->contract->phone;

        if ($phone) {
            $this->whatsapp->send($phone, $notification->renderMessage());
        }
    }
}
