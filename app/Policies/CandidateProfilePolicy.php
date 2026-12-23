<?php

namespace App\Policies;

use App\Models\CandidateProfile;
use App\Models\User;

class CandidateProfilePolicy
{
    public function view(User $user, CandidateProfile $candidateProfile): bool
    {
        return $user->isAdmin()
            || $user->isEmployer()
            || $candidateProfile->user_id === $user->id;
    }

    public function update(User $user, CandidateProfile $candidateProfile): bool
    {
        return $user->isCandidate() && $candidateProfile->user_id === $user->id;
    }
}