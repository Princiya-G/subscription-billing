<?php

namespace App\Http\Controllers;

use App\Models\Merchant;
use Illuminate\Support\Facades\DB;

class DailyUsagePageController extends Controller
{
    public function index(Merchant $merchant)
    {
        $dailyUsages = DB::table('daily_usage_summaries')
            ->join(
                'customers',
                'daily_usage_summaries.customer_id',
                '=',
                'customers.id'
            )
            ->where('daily_usage_summaries.merchant_id', $merchant->id)
            ->select(
                'daily_usage_summaries.id',
                'daily_usage_summaries.customer_id',
                'daily_usage_summaries.usage_date',
                'daily_usage_summaries.total_usage',
                'daily_usage_summaries.total_events',
                'daily_usage_summaries.created_at',
                'customers.name as customer_name'
            )
            ->orderByDesc('daily_usage_summaries.usage_date')
            ->orderByDesc('daily_usage_summaries.id')
            ->paginate(20);

        return view('daily-usage.index', compact(
            'merchant',
            'dailyUsages'
        ));
    }
}
