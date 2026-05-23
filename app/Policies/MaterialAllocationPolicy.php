<?php

namespace App\Policies;

use App\Models\MaterialAllocation;
use App\Models\User;

class MaterialAllocationPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasAnyRole(['Admin', 'Store Manager']);
    }

    public function view(User $user, MaterialAllocation $allocation): bool
    {
        return $this->viewAny($user);
    }
}
