<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\ApplyOpportunityRequest;
use App\Http\Resources\ApplicationResource;
use App\Models\Application;
use App\Models\Opportunity;
use App\Services\ApplicationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\Gate;

class ApplicationController extends Controller
{
    public function __construct(private readonly ApplicationService $service)
    {
    }

    public function index(Request $request): AnonymousResourceCollection
    {
        $user = $request->user();

        $query = Application::query()
            ->with(['opportunity.company:id,name,slug', 'candidate:id,name,email,role,is_active'])
            ->latest('applied_at');

        if ($user->isCandidate()) {
            $query->where('candidate_id', $user->id);
        } elseif ($user->isEmployer()) {
            $query->whereHas('opportunity.company', fn ($q) => $q->where('owner_user_id', $user->id));
        }

        return ApplicationResource::collection($query->paginate(15));
    }

    public function apply(ApplyOpportunityRequest $request, Opportunity $opportunity): JsonResponse
    {
        Gate::authorize('create', Application::class);

        $application = $this->service->apply($opportunity, $request->user(), $request->validated());

        return ApplicationResource::make($application)
            ->response()
            ->setStatusCode(201);
    }
}