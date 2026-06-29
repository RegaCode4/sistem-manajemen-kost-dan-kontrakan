<?php

namespace App\Policies;

use App\Models\TenantContract;
use App\Models\User;

class TenantContractPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->is_active;
    }

    public function view(User $user, TenantContract $contract): bool
    {
        return $user->is_active;
    }

    public function create(User $user): bool
    {
        return $user->is_active;
    }

    public function update(User $user, TenantContract $contract): bool
    {
        return $user->is_active;
    }

    public function delete(User $user, TenantContract $contract): bool
    {
        return $user->isOwner();
    }
}
