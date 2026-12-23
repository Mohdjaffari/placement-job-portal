<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdateCandidateProfileRequest;
use App\Models\CandidateProfile;
use App\Services\CandidateProfileService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class CandidateProfileController extends Controller
{
    public function __construct(private readonly CandidateProfileService $service)
    {
    }

    public function show(Request $request): JsonResponse
    {
        $profile = CandidateProfile::firstOrCreate(
            ['user_id' => $request->user()->id],
            ['availability_status' => 'open', 'experience_years' => 0]
        );

        Gate::authorize('view', $profile);

        return response()->json($profile->load('skills'));
    }

    public function update(UpdateCandidateProfileRequest $request): JsonResponse
    {
        $profile = CandidateProfile::firstOrCreate(
            ['user_id' => $request->user()->id],
            ['availability_status' => 'open', 'experience_years' => 0]
        );

        Gate::authorize('update', $profile);

        $updated = $this->service->update($profile, $request->validated());

        return response()->json($updated);
    }
}