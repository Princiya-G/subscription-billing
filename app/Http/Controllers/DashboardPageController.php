<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Merchant;

class DashboardPageController extends Controller
{
    public function index(Merchant $merchant)
    {
        return view('dashboard.index', compact('merchant'));
    }
}
