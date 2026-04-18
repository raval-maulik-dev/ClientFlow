<?php

namespace App\Policies;

use App\Models\FollowUp;
use App\Models\User;

class FollowUpPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->tenant_id !== null;
    }

    public function view(User $user, FollowUp $followUp): bool
    {
        return $user->tenant_id === $followUp->tenant_id;
    }

    public function create(User $user): bool
    {
        return $user->tenant_id !== null;
    }

    public function update(User $user, FollowUp $followUp): bool
    {
        return $user->tenant_id === $followUp->tenant_id;
    }

    public function delete(User $user, FollowUp $followUp): bool
    {
        return $user->tenant_id === $followUp->tenant_id;
    }

    public function complete(User $user, FollowUp $followUp): bool
    {
        return $user->tenant_id === $followUp->tenant_id;
    }

    public function skip(User $user, FollowUp $followUp): bool
    {
        return $user->tenant_id === $followUp->tenant_id;
    }
}
