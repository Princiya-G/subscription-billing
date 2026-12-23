<?php

namespace App\Http\Controllers;

use App\Models\Merchant;
use Illuminate\Support\Facades\DB;

class UsagePageController extends Controller
{
    public function index(Merchant $merchant)
    {
        $usages = DB::table('usage_events')
            ->join('customers', 'usage_events.customer_id', '=', 'customers.id')
            ->where('usage_events.merchant_id', $merchant->id)
            ->select(
                'usage_events.*',
                'customers.name as customer_name'
            )
            ->latest('usage_events.id')
            ->paginate(20);

        return view('usage.index', compact('merchant', 'usages'));
    }
}
