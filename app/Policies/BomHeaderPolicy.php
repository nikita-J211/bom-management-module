<?php

namespace App\Policies;

use App\Models\BomHeader;
use App\Models\User;

class BomHeaderPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasAnyRole(['Admin', 'Engineer', 'Purchase Dept', 'Store Manager']);
    }

    public function view(User $user, BomHeader $bomHeader): bool
    {
        return $this->viewAny($user);
    }

    public function create(User $user): bool
    {
        return $user->hasAnyRole(['Admin', 'Engineer']);
    }

    public function update(User $user, BomHeader $bomHeader): bool
    {
        return false;
    }

    public function delete(User $user, BomHeader $bomHeader): bool
    {
        return $user->hasRole('Admin');
    }
}
