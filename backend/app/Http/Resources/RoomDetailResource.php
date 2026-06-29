<?php

namespace App\Http\Resources;

use App\Models\RentalRoom;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

/**
 * @mixin RentalRoom
 */
class RoomDetailResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'room_code' => $this->room_code,
            'type' => $this->type,
            'floor' => $this->floor,
            'monthly_price' => (float) $this->monthly_price,
            'area_m2' => $this->area_m2 !== null ? (float) $this->area_m2 : null,
            'max_occupants' => $this->max_occupants,
            'status' => $this->status,
            'is_featured' => (bool) $this->is_featured,
            'primary_photo_url' => $this->primaryPhoto
                ? Storage::disk('public')->url($this->primaryPhoto->path)
                : null,
            'photos' => $this->whenLoaded(
                'photos',
                fn () => $this->photos
                    ->map(fn ($photo) => Storage::disk('public')->url($photo->path))
                    ->values()
            ),
            'facilities' => FacilityResource::collection($this->whenLoaded('facilityList')),
        ];
    }
}
