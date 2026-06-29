<?php

namespace App\Notifications;

use App\Models\BookingRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class BookingReceivedNotification extends Notification
{
    use Queueable;

    public function __construct(public BookingRequest $booking) {}

    /**
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject(__('Pengajuan Sewa Baru'))
            ->line(__(':name mengajukan sewa untuk kamar :room.', [
                'name' => $this->booking->full_name,
                'room' => $this->booking->room->room_code,
            ]))
            ->line(__('Telepon: :phone', ['phone' => $this->booking->phone]))
            ->action(__('Lihat Pengajuan'), route('bookings.index'));
    }

    /**
     * @return array<string, mixed>
     */
    public function toDatabase(object $notifiable): array
    {
        return [
            'type' => 'booking_received',
            'booking_id' => $this->booking->id,
            'full_name' => $this->booking->full_name,
            'room_code' => $this->booking->room->room_code,
            'phone' => $this->booking->phone,
            'message' => __(':name mengajukan sewa kamar :room', [
                'name' => $this->booking->full_name,
                'room' => $this->booking->room->room_code,
            ]),
        ];
    }
}
