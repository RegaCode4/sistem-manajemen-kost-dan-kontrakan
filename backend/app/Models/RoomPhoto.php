<?php

namespace App\Models;

use Database\Factories\RoomPhotoFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property int $room_id
 * @property string $path
 * @property bool $is_primary
 */
class RoomPhoto extends Model
{
    /** @use HasFactory<RoomPhotoFactory> */
    use HasFactory;

    protected $fillable = ['room_id', 'path', 'is_primary'];

    protected function casts(): array
    {
        return [
            'is_primary' => 'boolean',
        ];
    }

    /**
     * @return BelongsTo<RentalRoom, $this>
     */
    public function room(): BelongsTo
    {
        return $this->belongsTo(RentalRoom::class, 'room_id');
    }
}
