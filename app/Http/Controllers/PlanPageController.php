<?php

namespace App\Http\Controllers;

use App\Models\Merchant;

class PlanPageController extends Controller
{
    public function index(Merchant $merchant)
    {
        return view('plans.index', compact('merchant'));
    }
}
