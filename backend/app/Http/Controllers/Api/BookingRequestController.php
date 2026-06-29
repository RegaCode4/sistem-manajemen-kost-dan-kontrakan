<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\BookingRequestRequest;
use App\Models\BookingRequest;
use App\Models\User;
use App\Notifications\BookingReceivedNotification;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Notification;

class BookingRequestController extends Controller
{
    /**
     * POST /api/booking-requests
     */
    public function store(BookingRequestRequest $request): JsonResponse
    {
        $booking = BookingRequest::query()->create([
            ...$request->validated(),
            'status' => BookingRequest::STATUS_NEW,
        ]);

        $booking->load('room');

        $staff = User::query()->where('is_active', true)->get();
        if ($staff->isNotEmpty()) {
            Notification::send($staff, new BookingReceivedNotification($booking));
        }

        return response()->json([
            'success' => true,
            'message' => __('Pengajuan sewa berhasil dikirim. Kami akan menghubungi Anda.'),
            'data' => [
                'id' => $booking->id,
                'status' => $booking->status,
            ],
        ], 201);
    }
}
