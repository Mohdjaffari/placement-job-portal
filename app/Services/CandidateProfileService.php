<?php

namespace App\Services;

use App\Models\CandidateProfile;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;

class CandidateProfileService
{
    public function update(CandidateProfile $profile, array $validated): CandidateProfile
    {
        return DB::transaction(function () use ($profile, $validated) {
            $profile->update(Arr::except($validated, ['skill_ids']));

            if (array_key_exists('skill_ids', $validated)) {
                $profile->skills()->sync($validated['skill_ids'] ?? []);
            }

            return $profile->load('skills');
        });
    }
}