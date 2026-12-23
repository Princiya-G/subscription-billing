<?php

namespace App\Http\Controllers;

use App\Models\Merchant;

class InvoicePageController extends Controller
{
    public function index(Merchant $merchant)
    {
        return view('invoices.index', compact('merchant'));
    }
}
