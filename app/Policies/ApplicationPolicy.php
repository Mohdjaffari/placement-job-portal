<?php

namespace App\Policies;

use App\Models\Application;
use App\Models\User;

class ApplicationPolicy
{
    public function view(User $user, Application $application): bool
    {
        if ($user->isAdmin() || $application->candidate_id === $user->id) {
            return true;
        }

        $application->loadMissing('opportunity.company');

        return $user->isEmployer() && $application->opportunity->company->owner_user_id === $user->id;
    }

    public function create(User $user): bool
    {
        return $user->isCandidate();
    }

    public function updateStatus(User $user, Application $application): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        $application->loadMissing('opportunity.company');

        return $user->isEmployer() && $application->opportunity->company->owner_user_id === $user->id;
    }

    public function withdraw(User $user, Application $application): bool
    {
        return $user->isCandidate() && $application->candidate_id === $user->id;
    }
}