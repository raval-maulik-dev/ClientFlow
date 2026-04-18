<?php

namespace App\Policies;

use App\Models\Purchase;
use App\Models\User;

class PurchasePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->tenant_id !== null;
    }

    public function view(User $user, Purchase $purchase): bool
    {
        return $user->tenant_id === $purchase->tenant_id;
    }

    public function create(User $user): bool
    {
        return $user->tenant_id !== null;
    }

    public function update(User $user, Purchase $purchase): bool
    {
        return $user->tenant_id === $purchase->tenant_id;
    }

    public function delete(User $user, Purchase $purchase): bool
    {
        return $user->tenant_id === $purchase->tenant_id;
    }
}
