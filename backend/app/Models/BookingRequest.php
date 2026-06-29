<?php

namespace App\Models;

use Database\Factories\BookingRequestFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int $room_id
 * @property string $full_name
 * @property string $phone
 * @property string|null $email
 * @property string|null $message
 * @property Carbon|null $preferred_start
 * @property string $status
 */
class BookingRequest extends Model
{
    /** @use HasFactory<BookingRequestFactory> */
    use HasFactory;

    public const STATUS_NEW = 'new';

    public const STATUS_CONTACTED = 'contacted';

    public const STATUS_APPROVED = 'approved';

    public const STATUS_REJECTED = 'rejected';

    protected $fillable = [
        'room_id',
        'full_name',
        'phone',
        'email',
        'message',
        'preferred_start',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'preferred_start' => 'date',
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
