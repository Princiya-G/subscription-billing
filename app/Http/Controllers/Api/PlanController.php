<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePlanRequest;
use App\Http\Resources\PlanResource;
use App\Models\Plan;
use App\Services\PlanCacheService;
use Illuminate\Http\Request;

class PlanController extends Controller
{
    public function __construct(
        private PlanCacheService $planCache
    ) {}

    public function index(Request $request)
    {
        $validated = $request->validate([
            'merchant_id' => ['required', 'integer', 'exists:merchants,id'],
            'per_page' => ['sometimes', 'integer', 'min:1', 'max:100'],
            'page' => ['sometimes', 'integer', 'min:1'],
        ]);

        $plans = $this->planCache->getMerchantPlans(
            (int) $validated['merchant_id'],
            (int) $request->query('page', 1),
            (int) ($validated['per_page'] ?? 10)
        );

        return PlanResource::collection($plans);
    }

    public function store(StorePlanRequest $request)
    {
        $plan = Plan::create($request->validated());

        $this->planCache->invalidatePlan($plan);

        return (new PlanResource($plan))
            ->response()
            ->setStatusCode(201);
    }

    public function show(Request $request, int $plan)
    {
        $validated = $request->validate([
            'merchant_id' => ['required', 'integer', 'exists:merchants,id'],
        ]);

        $record = Plan::where('merchant_id', $validated['merchant_id'])
            ->findOrFail($plan);

        return new PlanResource(
            $this->planCache->getPlan($record->id)
        );
    }

    public function update(
        StorePlanRequest $request,
        int $plan
    ) {
        $validated = $request->validated();

        $record = Plan::where('merchant_id', $validated['merchant_id'])
            ->findOrFail($plan);

        $record->update($validated);

        $this->planCache->invalidatePlan($record);

        return new PlanResource($record->fresh());
    }

    public function destroy(Request $request, int $plan)
    {
        $validated = $request->validate([
            'merchant_id' => ['required', 'integer', 'exists:merchants,id'],
        ]);

        $record = Plan::where('merchant_id', $validated['merchant_id'])
            ->findOrFail($plan);

        $this->planCache->forgetPlan($record->id);
        $record->delete();
        $this->planCache->forgetMerchantPlans((int) $validated['merchant_id']);

        return response()->json([
            'success' => true,
            'message' => 'Plan deleted successfully',
        ]);
    }
}
