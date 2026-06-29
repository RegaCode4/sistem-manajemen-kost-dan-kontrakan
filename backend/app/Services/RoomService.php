<?php

namespace App\Services;

use App\Events\RoomAvailabilityChanged;
use App\Models\RentalRoom;
use Illuminate\Support\Facades\DB;

class RoomService
{
    /**
     * Update a room's status and broadcast the change when availability shifts.
     */
    public function changeStatus(RentalRoom $room, string $status): RentalRoom
    {
        $original = $room->status;

        if ($original === $status) {
            return $room;
        }

        $room->update(['status' => $status]);

        RoomAvailabilityChanged::dispatch($room->fresh());

        return $room;
    }

    /**
     * Sync the gallery photo flagged as primary onto the room's main photo column.
     */
    public function setPrimaryPhoto(RentalRoom $room, int $photoId): void
    {
        DB::transaction(function () use ($room, $photoId) {
            $room->photos()->update(['is_primary' => false]);
            $photo = $room->photos()->whereKey($photoId)->first();

            if ($photo !== null) {
                $photo->update(['is_primary' => true]);
                $room->update(['photo' => $photo->path]);
            }
        });
    }
}
