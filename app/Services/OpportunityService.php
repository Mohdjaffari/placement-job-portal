<?php

namespace App\Services;

use App\Enums\OpportunityStatus;
use App\Models\Company;
use App\Models\Opportunity;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class OpportunityService
{
    public function create(Company $company, array $validated): Opportunity
    {
        return DB::transaction(function () use ($company, $validated) {
            $data = Arr::except($validated, ['company_id', 'skill_ids']);
            $isPublishing = ($data['status'] ?? null) === OpportunityStatus::Active->value;

            $opportunity = $company->opportunities()->create([
                ...$data,
                'slug' => Str::slug($data['title']).'-'.Str::lower(Str::random(6)),
                'published_at' => $isPublishing ? now() : null,
            ]);

            if (! empty($validated['skill_ids'])) {
                $opportunity->skills()->sync($validated['skill_ids']);
            }

            return $opportunity->load(['company', 'skills']);
        });
    }

    public function update(Opportunity $opportunity, array $validated): Opportunity
    {
        return DB::transaction(function () use ($opportunity, $validated) {
            $data = Arr::except($validated, ['skill_ids']);

            if (($data['status'] ?? null) === OpportunityStatus::Active->value && ! $opportunity->published_at) {
                $data['published_at'] = now();
            }

            $opportunity->update($data);

            if (array_key_exists('skill_ids', $validated)) {
                $opportunity->skills()->sync($validated['skill_ids'] ?? []);
            }

            return $opportunity->load(['company', 'skills']);
        });
    }

    public function delete(Opportunity $opportunity): void
    {
        DB::transaction(fn () => $opportunity->delete());
    }
}