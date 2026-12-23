<?php

namespace App\Services;

use App\Models\Plan;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Cache;

class PlanCacheService
{
    private const CACHE_TTL = 1800; // 30 minutes

    public function getMerchantPlans(
        int $merchantId,
        int $page = 1,
        int $perPage = 10
    ): LengthAwarePaginator {
        $versionKey = "merchant_plans_version_{$merchantId}";

        $version = Cache::get($versionKey, 1);

        $cacheKey = "merchant_plans_{$merchantId}_v{$version}_page_{$page}_limit_{$perPage}";

        return Cache::remember(
            $cacheKey,
            self::CACHE_TTL,
            fn () => Plan::where('merchant_id', $merchantId)
                ->latest()
                ->paginate($perPage, ['*'], 'page', $page)
        );
    }

    public function getPlan(int $planId): Plan
    {
        return Cache::remember(
            "plan_details_{$planId}",
            self::CACHE_TTL,
            fn () => Plan::findOrFail($planId)
        );
    }

    public function forgetPlan(int $planId): void
    {
        Cache::forget("plan_details_{$planId}");
    }

    public function forgetMerchantPlans(int $merchantId): void
    {
        $versionKey = "merchant_plans_version_{$merchantId}";

        // Initialize version if it does not exist.
        Cache::add($versionKey, 1);

        // Incrementing the version invalidates all previous list keys.
        Cache::increment($versionKey);
    }

    public function invalidatePlan(Plan $plan): void
    {
        $this->forgetPlan($plan->id);

        $this->forgetMerchantPlans($plan->merchant_id);
    }
}
