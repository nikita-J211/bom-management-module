<?php

namespace App\Policies;

use App\Models\PurchaseIntent;
use App\Models\User;

class PurchaseIntentPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasAnyRole(['Admin', 'Purchase Dept']);
    }

    public function updateAny(User $user): bool
    {
        return $user->hasAnyRole(['Admin', 'Purchase Dept']);
    }

    public function update(User $user, PurchaseIntent $intent): bool
    {
        return $this->updateAny($user);
    }
}
