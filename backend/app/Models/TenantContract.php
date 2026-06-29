<?php

namespace App\Models;

use Database\Factories\TenantContractFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int $room_id
 * @property string $tenant_name
 * @property string|null $id_number
 * @property string|null $id_document
 * @property string|null $phone
 * @property string|null $emergency_contact
 * @property Carbon $contract_start
 * @property Carbon $contract_end
 * @property string $monthly_rent
 * @property string $deposit_paid
 * @property string $payment_status
 * @property string $status
 * @property bool $is_blacklisted
 * @property string|null $notes
 */
class TenantContract extends Model
{
    /** @use HasFactory<TenantContractFactory> */
    use HasFactory;

    public const STATUS_ACTIVE = 'active';

    public const STATUS_TERMINATED = 'terminated';

    public const STATUS_COMPLETED = 'completed';

    public const PAYMENT_CURRENT = 'current';

    public const PAYMENT_OVERDUE = 'overdue';

    public const PAYMENT_PAID_AHEAD = 'paid_ahead';

    protected $fillable = [
        'room_id',
        'tenant_name',
        'id_number',
        'id_document',
        'phone',
        'emergency_contact',
        'contract_start',
        'contract_end',
        'monthly_rent',
        'deposit_paid',
        'payment_status',
        'status',
        'is_blacklisted',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'contract_start' => 'date',
            'contract_end' => 'date',
            'monthly_rent' => 'decimal:2',
            'deposit_paid' => 'decimal:2',
            'is_blacklisted' => 'boolean',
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
     * @return HasMany<Invoice, $this>
     */
    public function invoices(): HasMany
    {
        return $this->hasMany(Invoice::class, 'contract_id');
    }

    /**
     * @return HasMany<TenantRating, $this>
     */
    public function ratings(): HasMany
    {
        return $this->hasMany(TenantRating::class, 'contract_id');
    }

    public function isActive(): bool
    {
        return $this->status === self::STATUS_ACTIVE;
    }
}
