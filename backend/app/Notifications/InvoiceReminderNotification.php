<?php

namespace App\Notifications;

use App\Models\Invoice;
use App\Models\Setting;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class InvoiceReminderNotification extends Notification
{
    use Queueable;

    public function __construct(
        public Invoice $invoice,
        public string $stage = 'before'
    ) {}

    /**
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $subject = $this->stage === 'before'
            ? __('Pengingat Jatuh Tempo Sewa')
            : __('Tagihan Sewa Telah Jatuh Tempo');

        return (new MailMessage)
            ->subject($subject)
            ->greeting(__('Halo :name', ['name' => $this->invoice->contract->tenant_name]))
            ->line($this->renderMessage())
            ->line(__('Nomor Invoice: :no', ['no' => $this->invoice->invoice_number]));
    }

    /**
     * @return array<string, mixed>
     */
    public function toDatabase(object $notifiable): array
    {
        return [
            'type' => 'invoice_reminder',
            'stage' => $this->stage,
            'invoice_id' => $this->invoice->id,
            'invoice_number' => $this->invoice->invoice_number,
            'tenant_name' => $this->invoice->contract->tenant_name,
            'amount' => $this->invoice->totalDue(),
            'due_date' => $this->invoice->due_date->toDateString(),
            'message' => $this->renderMessage(),
        ];
    }

    public function renderMessage(): string
    {
        $key = $this->stage === 'before' ? 'reminder_template_before' : 'reminder_template_after';
        $template = Setting::get($key, '');

        return strtr($template, [
            '{tenant}' => $this->invoice->contract->tenant_name,
            '{room}' => $this->invoice->contract->room->room_code,
            '{amount}' => number_format($this->invoice->totalDue(), 0, ',', '.'),
            '{due_date}' => $this->invoice->due_date->format('d M Y'),
        ]);
    }
}
