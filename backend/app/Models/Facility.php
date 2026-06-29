<?php

namespace App\Models;

use Database\Factories\FacilityFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

/**
 * @property int $id
 * @property string $name
 * @property string|null $icon
 */
class Facility extends Model
{
    /** @use HasFactory<FacilityFactory> */
    use HasFactory;

    protected $fillable = ['name', 'icon'];

    /**
     * @return BelongsToMany<RentalRoom, $this>
     */
    public function rooms(): BelongsToMany
    {
        return $this->belongsToMany(RentalRoom::class, 'room_facility', 'facility_id', 'room_id');
    }
}
