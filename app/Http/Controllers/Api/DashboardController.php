<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Merchant;
use App\Models\Subscription;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index(Merchant $merchant)
    {
        $today = now()->startOfDay();

        // Current month-to-date.
        $currentMonthStart = $today->copy()->startOfMonth();
        $currentMonthEnd = $today->copy()->addDay();

        // Compare the same number of days in the previous month.
        $previousMonthStart = $currentMonthStart->copy()->subMonth();
        $previousMonthEnd = $previousMonthStart->copy()
            ->addDays($today->day);

        // 1. Top 5 usage customers this month.
        $topUsageCustomers = DB::table('daily_usage_summaries')
            ->join(
                'customers',
                'customers.id',
                '=',
                'daily_usage_summaries.customer_id'
            )
            ->where('daily_usage_summaries.merchant_id', $merchant->id)
            ->where(
                'daily_usage_summaries.usage_date',
                '>=',
                $currentMonthStart->toDateString()
            )
            ->where(
                'daily_usage_summaries.usage_date',
                '<',
                $currentMonthEnd->toDateString()
            )
            ->select(
                'customers.id as customer_id',
                'customers.name as customer_name'
            )
            ->selectRaw(
                'SUM(daily_usage_summaries.total_usage) as total_usage'
            )
            ->groupBy('customers.id', 'customers.name')
            ->orderByDesc('total_usage')
            ->limit(5)
            ->get();

        // 2. Projected overage revenue for active billing cycles.
        $projectedOverageRevenue = 0;

        $subscriptions = Subscription::query()
            ->with(['plan'])
            ->where('merchant_id', $merchant->id)
            ->where('status', 'active')
            ->where('current_period_start', '<=', now())
            ->where('current_period_end', '>', now())
            ->get();

        foreach ($subscriptions as $subscription) {

            $plan = $subscription->plan;

            if (!$plan) {
                continue;
            }

            $periodStart = Carbon::parse(
                $subscription->current_period_start
            );

            $periodEnd = Carbon::parse(
                $subscription->current_period_end
            );

            $totalPeriodSeconds = $periodStart->diffInSeconds(
                $periodEnd
            );

            $elapsedSeconds = $periodStart->diffInSeconds(
                now()
            );

            if ($totalPeriodSeconds <= 0) {
                continue;
            }

            $elapsedFraction = min(
                1,
                max(0, $elapsedSeconds / $totalPeriodSeconds)
            );

            // Avoid projecting from an extremely small elapsed period.
            if ($elapsedFraction < 0.01) {
                continue;
            }

            $usageSoFar = DB::table('usage_events')
                ->where('merchant_id', $merchant->id)
                ->where('customer_id', $subscription->customer_id)
                ->where(
                    'occurred_at',
                    '>=',
                    $periodStart
                )
                ->where(
                    'occurred_at',
                    '<',
                    now()
                )
                ->sum('quantity');

            $projectedUsage = (int) ceil(
                $usageSoFar / $elapsedFraction
            );

            $includedUnits = (int) $plan->included_usage_units;

            $projectedExtraUnits = max(
                0,
                $projectedUsage - $includedUnits
            );

            $projectedOverageRevenue +=
                $projectedExtraUnits *
                (float) $plan->overage_rate_per_unit;
        }

        // 3. Churn risk customers.
        $currentUsage = DB::table('daily_usage_summaries')
            ->select('customer_id')
            ->selectRaw('SUM(total_usage) as total_usage')
            ->where('merchant_id', $merchant->id)
            ->where(
                'usage_date',
                '>=',
                $currentMonthStart->toDateString()
            )
            ->where(
                'usage_date',
                '<',
                $currentMonthEnd->toDateString()
            )
            ->groupBy('customer_id')
            ->get()
            ->keyBy('customer_id');

        $previousUsage = DB::table('daily_usage_summaries')
            ->select('customer_id')
            ->selectRaw('SUM(total_usage) as total_usage')
            ->where('merchant_id', $merchant->id)
            ->where(
                'usage_date',
                '>=',
                $previousMonthStart->toDateString()
            )
            ->where(
                'usage_date',
                '<',
                $previousMonthEnd->toDateString()
            )
            ->groupBy('customer_id')
            ->get()
            ->keyBy('customer_id');

        $churnRiskCustomers = [];

        foreach ($previousUsage as $customerId => $previous) {

            $lastMonthUsage = (int) $previous->total_usage;

            if ($lastMonthUsage <= 0) {
                continue;
            }

            $thisMonthUsage = (int) (
                $currentUsage[$customerId]->total_usage ?? 0
            );

            $dropPercentage = (
                ($lastMonthUsage - $thisMonthUsage)
                / $lastMonthUsage
            ) * 100;

            if ($dropPercentage > 50) {

                $customer = DB::table('customers')
                    ->where('id', $customerId)
                    ->where('merchant_id', $merchant->id)
                    ->first();

                if (!$customer) {
                    continue;
                }

                $churnRiskCustomers[] = [
                    'customer_id' => $customer->id,
                    'customer_name' => $customer->name,
                    'last_month_usage' => $lastMonthUsage,
                    'current_month_usage' => $thisMonthUsage,
                    'usage_drop_percentage' => round(
                        $dropPercentage,
                        2
                    ),
                ];
            }
        }

        return response()->json([
            'success' => true,
            'data' => [
                'top_usage_customers' => $topUsageCustomers,
                'projected_overage_revenue' => round(
                    $projectedOverageRevenue,
                    2
                ),
                'churn_risk_customers' => $churnRiskCustomers,
            ],
        ]);
    }
}
