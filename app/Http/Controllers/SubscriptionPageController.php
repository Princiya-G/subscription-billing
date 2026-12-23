<?php

namespace App\Http\Controllers;

use App\Models\Merchant;

class SubscriptionPageController extends Controller
{
    public function index(Merchant $merchant)
    {
        return view('subscriptions.index', compact('merchant'));
    }
}
