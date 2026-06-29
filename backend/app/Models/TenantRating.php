<?php

namespace App\Models;

use Database\Factories\TenantRatingFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property int $contract_id
 * @property int|null $payment_score
 * @property int|null $cleanliness_score
 * @property int|null $behavior_score
 * @property string|null $notes
 */
class TenantRating extends Model
{
    /** @use HasFactory<TenantRatingFactory> */
    use HasFactory;

    protected $fillable = [
        'contract_id',
        'payment_score',
        'cleanliness_score',
        'behavior_score',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'payment_score' => 'integer',
            'cleanliness_score' => 'integer',
            'behavior_score' => 'integer',
        ];
    }

    /**
     * @return BelongsTo<TenantContract, $this>
     */
    public function contract(): BelongsTo
    {
        return $this->belongsTo(TenantContract::class, 'contract_id');
    }

    public function averageScore(): float
    {
        $scores = array_filter([
            $this->payment_score,
            $this->cleanliness_score,
            $this->behavior_score,
        ], fn ($v) => $v !== null);

        return $scores === [] ? 0.0 : round(array_sum($scores) / count($scores), 1);
    }
}
