<?php

namespace App\Models;

use Database\Factories\MaintenanceRequestFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int $room_id
 * @property string $title
 * @property string|null $description
 * @property string $status
 * @property string $cost
 * @property Carbon $reported_at
 * @property Carbon|null $resolved_at
 */
class MaintenanceRequest extends Model
{
    /** @use HasFactory<MaintenanceRequestFactory> */
    use HasFactory;

    public const STATUS_OPEN = 'open';

    public const STATUS_IN_PROGRESS = 'in_progress';

    public const STATUS_DONE = 'done';

    protected $fillable = [
        'room_id',
        'title',
        'description',
        'status',
        'cost',
        'reported_at',
        'resolved_at',
    ];

    protected function casts(): array
    {
        return [
            'reported_at' => 'date',
            'resolved_at' => 'date',
            'cost' => 'decimal:2',
        ];
    }

    /**
     * @return BelongsTo<RentalRoom, $this>
     */
    public function room(): BelongsTo
    {
        return $this->belongsTo(RentalRoom::class, 'room_id');
    }

    /**
     * @return MorphMany<Expense, $this>
     */
    public function expenses(): MorphMany
    {
        return $this->morphMany(Expense::class, 'source');
    }
}
