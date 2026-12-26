<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreOpportunityRequest;
use App\Http\Requests\UpdateOpportunityRequest;
use App\Http\Resources\OpportunityResource;
use App\Models\Company;
use App\Models\Opportunity;
use App\Services\OpportunityService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\Gate;

class OpportunityController extends Controller
{
    public function __construct(private readonly OpportunityService $service)
    {
    }

    public function index(): AnonymousResourceCollection
    {
        $opportunities = Opportunity::query()
            ->active()
            ->with(['company:id,name,slug,city,is_verified', 'skills:id,name,slug'])
            ->latest('published_at')
            ->paginate(15);

        return OpportunityResource::collection($opportunities);
    }

    public function show(Opportunity $opportunity): OpportunityResource
    {
        Gate::authorize('view', $opportunity);

        return OpportunityResource::make(
            $opportunity->load(['company:id,name,slug,city,is_verified', 'skills:id,name,slug'])
        );
    }

    public function store(StoreOpportunityRequest $request): JsonResponse
    {
        Gate::authorize('create', Opportunity::class);

        $validated = $request->validated();
        $company = Company::findOrFail($validated['company_id']);
        Gate::authorize('update', $company);

        $opportunity = $this->service->create($company, $validated);

        return OpportunityResource::make($opportunity)
            ->response()
            ->setStatusCode(201);
    }

    public function update(UpdateOpportunityRequest $request, Opportunity $opportunity): OpportunityResource
    {
        Gate::authorize('update', $opportunity);

        return OpportunityResource::make(
            $this->service->update($opportunity, $request->validated())
        );
    }

    public function destroy(Opportunity $opportunity): JsonResponse
    {
        Gate::authorize('delete', $opportunity);

        $this->service->delete($opportunity);

        return response()->json(null, 204);
    }
}