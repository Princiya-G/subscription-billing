<?php

namespace App\Http\Controllers;

use App\Models\Merchant;

class CustomerPageController extends Controller
{
    public function index(Merchant $merchant)
    {
        return view('customers.index', compact('merchant'));
    }
}
