<?php

namespace App\Policies;

use App\Models\RentalRoom;
use App\Models\User;

class RentalRoomPolicy
{
    /**
     * Owner and admin staff may manage rooms. Deletion is restricted to owners.
     */
    public function viewAny(User $user): bool
    {
        return $user->is_active;
    }

    public function view(User $user, RentalRoom $rentalRoom): bool
    {
        return $user->is_active;
    }

    public function create(User $user): bool
    {
        return $user->is_active;
    }

    public function update(User $user, RentalRoom $rentalRoom): bool
    {
        return $user->is_active;
    }

    public function delete(User $user, RentalRoom $rentalRoom): bool
    {
        return $user->isOwner();
    }
}
