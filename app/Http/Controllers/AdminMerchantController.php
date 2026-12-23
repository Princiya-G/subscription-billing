<?php

namespace App\Http\Controllers;

use App\Models\Merchant;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AdminMerchantController extends Controller
{
    public function index()
    {
        $merchants = Merchant::latest()->paginate(15);

        return view('admin.merchants.index', compact('merchants'));
    }

    public function create()
    {
        return view('admin.merchants.form');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'slug' => ['required', 'string', 'max:150', 'unique:merchants,slug'],
            'email' => ['nullable', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:20'],
            'currency' => ['required', 'string', 'size:3'],
            'status' => ['required', Rule::in(['active', 'inactive'])],
        ]);

        Merchant::create($data);

        return redirect()
            ->route('admin.merchants.index')
            ->with('success', 'Merchant created successfully.');
    }

    public function edit(Merchant $merchant)
    {
        return view('admin.merchants.form', compact('merchant'));
    }

    public function update(Request $request, Merchant $merchant)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'slug' => [
                'required',
                'string',
                'max:150',
                Rule::unique('merchants', 'slug')->ignore($merchant->id),
            ],
            'email' => ['nullable', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:20'],
            'currency' => ['required', 'string', 'size:3'],
            'status' => ['required', Rule::in(['active', 'inactive'])],
        ]);

        $merchant->update($data);

        return redirect()
            ->route('admin.merchants.index')
            ->with('success', 'Merchant updated successfully.');
    }

    public function destroy(Merchant $merchant)
    {
        if (
            $merchant->customers()->exists() ||
            $merchant->subscriptions()->exists() ||
            $merchant->invoices()->exists()
        ) {
            return back()->with(
                'error',
                'Merchant has existing records and cannot be deleted.'
            );
        }

        $merchant->delete();

        return back()->with('success', 'Merchant deleted successfully.');
    }
}
