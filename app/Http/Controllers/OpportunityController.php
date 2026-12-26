<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreOpportunityRequest;
use App\Http\Requests\UpdateOpportunityRequest;
use App\Models\Company;
use App\Models\Opportunity;
use App\Services\OpportunityService;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Gate;

class OpportunityController extends Controller
{
    public function __construct(private readonly OpportunityService $service)
    {
    }

    public function index(): JsonResponse
    {
        $opportunities = Opportunity::query()
            ->active()
            ->with([
                'company:id,name,slug,city,is_verified',
                'skills:id,name,slug',
            ])
            ->latest('published_at')
            ->paginate(15);

        return response()->json($opportunities);
    }

    public function show(Opportunity $opportunity): JsonResponse
    {
        Gate::authorize('view', $opportunity);

        return response()->json($opportunity->load([
            'company:id,name,slug,city,is_verified',
            'skills:id,name,slug',
        ]));
    }

    public function store(StoreOpportunityRequest $request): JsonResponse
    {
        Gate::authorize('create', Opportunity::class);

        $validated = $request->validated();
        $company = Company::findOrFail($validated['company_id']);
        Gate::authorize('update', $company);

        $opportunity = $this->service->create($company, $validated);

        return response()->json($opportunity, 201);
    }

    public function update(UpdateOpportunityRequest $request, Opportunity $opportunity): JsonResponse
    {
        Gate::authorize('update', $opportunity);

        $updated = $this->service->update($opportunity, $request->validated());

        return response()->json($updated);
    }

    public function destroy(Opportunity $opportunity): JsonResponse
    {
        Gate::authorize('delete', $opportunity);

        $this->service->delete($opportunity);

        return response()->json(null, 204);
    }
}