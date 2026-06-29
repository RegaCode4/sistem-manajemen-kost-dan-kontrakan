<?php

namespace App\Models;

use Database\Factories\RentalRoomFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

/**
 * @property int $id
 * @property string $room_code
 * @property string $type
 * @property int $floor
 * @property string $monthly_price
 * @property string|null $facilities
 * @property int $max_occupants
 * @property string|null $area_m2
 * @property string|null $photo
 * @property string $status
 * @property bool $is_featured
 */
class RentalRoom extends Model
{
    /** @use HasFactory<RentalRoomFactory> */
    use HasFactory;

    public const STATUS_AVAILABLE = 'available';

    public const STATUS_OCCUPIED = 'occupied';

    public const STATUS_MAINTENANCE = 'maintenance';

    protected $fillable = [
        'room_code',
        'type',
        'floor',
        'monthly_price',
        'facilities',
        'max_occupants',
        'area_m2',
        'photo',
        'status',
        'is_featured',
    ];

    protected function casts(): array
    {
        return [
            'monthly_price' => 'decimal:2',
            'area_m2' => 'decimal:2',
            'floor' => 'integer',
            'max_occupants' => 'integer',
            'is_featured' => 'boolean',
        ];
    }

    /**
     * @return HasMany<RoomPhoto, $this>
     */
    public function photos(): HasMany
    {
        return $this->hasMany(RoomPhoto::class, 'room_id');
    }

    /**
     * @return HasOne<RoomPhoto, $this>
     */
    public function primaryPhoto(): HasOne
    {
        return $this->hasOne(RoomPhoto::class, 'room_id')->where('is_primary', true);
    }

    /**
     * @return BelongsToMany<Facility, $this>
     */
    public function facilityList(): BelongsToMany
    {
        return $this->belongsToMany(Facility::class, 'room_facility', 'room_id', 'facility_id');
    }

    /**
     * @return HasMany<TenantContract, $this>
     */
    public function contracts(): HasMany
    {
        return $this->hasMany(TenantContract::class, 'room_id');
    }

    /**
     * @return HasOne<TenantContract, $this>
     */
    public function activeContract(): HasOne
    {
        return $this->hasOne(TenantContract::class, 'room_id')
            ->where('status', TenantContract::STATUS_ACTIVE)
            ->latestOfMany();
    }

    /**
     * @return HasMany<MaintenanceRequest, $this>
     */
    public function maintenanceRequests(): HasMany
    {
        return $this->hasMany(MaintenanceRequest::class, 'room_id');
    }

    /**
     * @return HasMany<Expense, $this>
     */
    public function expenses(): HasMany
    {
        return $this->hasMany(Expense::class, 'room_id');
    }

    /**
     * @return HasMany<BookingRequest, $this>
     */
    public function bookingRequests(): HasMany
    {
        return $this->hasMany(BookingRequest::class, 'room_id');
    }

    public function isAvailable(): bool
    {
        return $this->status === self::STATUS_AVAILABLE;
    }
}
