<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateCandidateProfileRequest;
use App\Http\Resources\CandidateProfileResource;
use App\Models\CandidateProfile;
use App\Services\CandidateProfileService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class CandidateProfileController extends Controller
{
    public function __construct(private readonly CandidateProfileService $service)
    {
    }

    public function show(Request $request): CandidateProfileResource
    {
        $profile = CandidateProfile::firstOrCreate(
            ['user_id' => $request->user()->id],
            ['availability_status' => 'open', 'experience_years' => 0]
        );

        Gate::authorize('view', $profile);

        return CandidateProfileResource::make($profile->load('skills:id,name,slug,category'));
    }

    public function update(UpdateCandidateProfileRequest $request): CandidateProfileResource
    {
        $profile = CandidateProfile::firstOrCreate(
            ['user_id' => $request->user()->id],
            ['availability_status' => 'open', 'experience_years' => 0]
        );

        Gate::authorize('update', $profile);

        return CandidateProfileResource::make(
            $this->service->update($profile, $request->validated())
        );
    }
}