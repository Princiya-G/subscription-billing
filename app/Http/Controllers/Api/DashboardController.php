<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Subscription;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index(int $merchant)
    {
        $merchantId = $merchant;
        $now = now();
        $today = $now->copy()->startOfDay();

        $currentMonthStart = $today->copy()->startOfMonth();

        // Compare the same number of days in the previous month.
        $previousMonthStart = $currentMonthStart->copy()->subMonth();

        $comparisonDays = min(
            $today->day,
            $previousMonthStart->daysInMonth
        );

        $previousMonthEnd = $previousMonthStart->copy()
            ->addDays($comparisonDays - 1);

        // 1. Top 5 usage customers.
        $topUsageCustomers = DB::table('daily_usage_summaries')
            ->join(
                'customers',
                'customers.id',
                '=',
                'daily_usage_summaries.customer_id'
            )
            ->where('daily_usage_summaries.merchant_id', $merchantId)
            ->whereBetween('daily_usage_summaries.usage_date', [
                $currentMonthStart->toDateString(),
                $today->toDateString(),
            ])
            ->select(
                'customers.id as customer_id',
                'customers.name as customer_name'
            )
            ->selectRaw('SUM(daily_usage_summaries.total_usage) as total_usage')
            ->groupBy('customers.id', 'customers.name')
            ->orderByDesc('total_usage')
            ->limit(5)
            ->get();

        // 2. Projected overage revenue.
        $projectedOverageRevenue = 0;

        $subscriptions = Subscription::query()
            ->with('plan')
            ->where('merchant_id', $merchantId)
            ->where('status', 'active')
            ->where('current_period_start', '<=', $now)
            ->where('current_period_end', '>', $now)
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

            $totalPeriodSeconds =
                $periodEnd->getTimestamp() - $periodStart->getTimestamp();

            $elapsedSeconds =
                $now->getTimestamp() - $periodStart->getTimestamp();

            if ($totalPeriodSeconds <= 0) {
                continue;
            }

            $elapsedFraction = min(
                1,
                max(0, $elapsedSeconds / $totalPeriodSeconds)
            );

            if ($elapsedFraction < 0.01) {
                continue;
            }

            $usageSoFar = DB::table('usage_events')
                ->where('merchant_id', $merchantId)
                ->where('customer_id', $subscription->customer_id)
                ->where('occurred_at', '>=', $periodStart)
                ->where('occurred_at', '<', $now)
                ->sum('quantity');

            $projectedUsage = (int) ceil(
                $usageSoFar / $elapsedFraction
            );

            $extraUnits = max(
                0,
                $projectedUsage - (int) $plan->included_usage_units
            );

            $projectedOverageRevenue +=
                $extraUnits * (float) $plan->overage_rate_per_unit;
        }

        // 3. Current month usage.
        $currentUsage = DB::table('daily_usage_summaries')
            ->select('customer_id')
            ->selectRaw('SUM(total_usage) as total_usage')
            ->where('merchant_id', $merchantId)
            ->whereBetween('usage_date', [
                $currentMonthStart->toDateString(),
                $today->toDateString(),
            ])
            ->groupBy('customer_id')
            ->get()
            ->keyBy('customer_id');

        // 4. Previous month usage.
        $previousUsage = DB::table('daily_usage_summaries')
            ->select('customer_id')
            ->selectRaw('SUM(total_usage) as total_usage')
            ->where('merchant_id', $merchantId)
            ->whereBetween('usage_date', [
                $previousMonthStart->toDateString(),
                $previousMonthEnd->toDateString(),
            ])
            ->groupBy('customer_id')
            ->get()
            ->keyBy('customer_id');

        // 5. Churn risk customers.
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
                    ->where('merchant_id', $merchantId)
                    ->first();

                if (!$customer) {
                    continue;
                }

                $churnRiskCustomers[] = [
                    'customer_id' => $customer->id,
                    'customer_name' => $customer->name,
                    'last_month_usage' => $lastMonthUsage,
                    'current_month_usage' => $thisMonthUsage,
                    'usage_drop_percentage' => round($dropPercentage, 2),
                ];
            }
        }

        // 6. Daily usage trend - Last 30 days.
        $chartStart = $today->copy()->subDays(29);

        $dailyUsageRecords = DB::table('daily_usage_summaries')
            ->select('usage_date')
            ->selectRaw('SUM(total_usage) as total_usage')
            ->selectRaw('SUM(total_events) as total_events')
            ->where('merchant_id', $merchantId)
            ->whereBetween('usage_date', [
                $chartStart->toDateString(),
                $today->toDateString(),
            ])
            ->groupBy('usage_date')
            ->orderBy('usage_date')
            ->get()
            ->keyBy(function ($record) {
                return Carbon::parse($record->usage_date)->toDateString();
            });

        $dailyUsageTrend = [];

        for ($date = $chartStart->copy(); $date->lte($today); $date->addDay()) {
            $dateKey = $date->toDateString();
            $record = $dailyUsageRecords->get($dateKey);

            $dailyUsageTrend[] = [
                'date' => $dateKey,
                'label' => $date->format('d M'),
                'total_usage' => (int) ($record->total_usage ?? 0),
                'total_events' => (int) ($record->total_events ?? 0),
            ];
        }

        // 7. Active subscriptions count.
        $activeSubscriptions = Subscription::query()
            ->where('merchant_id', $merchantId)
            ->where('status', 'active')
            ->count();

        return response()->json([
            'success' => true,
            'data' => [
                'top_usage_customers' => $topUsageCustomers,
                'projected_overage_revenue' => round(
                    $projectedOverageRevenue,
                    2
                ),
                'churn_risk_customers' => $churnRiskCustomers,
                'daily_usage_trend' => $dailyUsageTrend,
                'active_subscriptions' => $activeSubscriptions,
            ],
        ]);
    }
}
