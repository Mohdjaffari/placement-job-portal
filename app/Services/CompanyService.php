<?php

namespace App\Services;

use App\Models\Company;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CompanyService
{
    public function create(User $owner, array $validated): Company
    {
        return DB::transaction(function () use ($owner, $validated) {
            return Company::create([
                ...$validated,
                'owner_user_id' => $owner->id,
                'slug' => Str::slug($validated['name']).'-'.Str::lower(Str::random(6)),
            ]);
        });
    }

    public function update(Company $company, array $validated): Company
    {
        return DB::transaction(function () use ($company, $validated) {
            $company->update($validated);

            return $company->fresh();
        });
    }
}