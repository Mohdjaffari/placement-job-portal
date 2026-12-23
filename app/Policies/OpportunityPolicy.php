<?php

namespace App\Policies;

use App\Models\Opportunity;
use App\Models\User;

class OpportunityPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Opportunity $opportunity): bool
    {
        return true;
    }

    public function create(User $user): bool
    {
        return $user->isEmployer();
    }

    public function update(User $user, Opportunity $opportunity): bool
    {
        $opportunity->loadMissing('company');

        return $user->isAdmin() || ($user->isEmployer() && $opportunity->company->owner_user_id === $user->id);
    }

    public function delete(User $user, Opportunity $opportunity): bool
    {
        $opportunity->loadMissing('company');

        return $user->isAdmin() || ($user->isEmployer() && $opportunity->company->owner_user_id === $user->id);
    }
}