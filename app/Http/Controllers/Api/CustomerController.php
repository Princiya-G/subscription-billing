<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCustomerRequest;
use App\Http\Resources\CustomerResource;
use App\Models\Customer;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function index(Request $request)
    {
        $validated = $request->validate([
            'merchant_id' => ['required', 'integer', 'exists:merchants,id'],
        ]);

        $customers = Customer::where('merchant_id', $validated['merchant_id'])
            ->with('merchant')
            ->latest()
            ->paginate(10);

        return CustomerResource::collection($customers);
    }

    public function store(StoreCustomerRequest $request)
    {
        $customer = Customer::create($request->validated());

        return (new CustomerResource($customer))
            ->response()
            ->setStatusCode(201);
    }

    public function show(Request $request, int $customer)
    {
        $validated = $request->validate([
            'merchant_id' => ['required', 'integer', 'exists:merchants,id'],
        ]);

        $record = Customer::where('merchant_id', $validated['merchant_id'])
            ->findOrFail($customer);

        return new CustomerResource($record);
    }

    public function update(StoreCustomerRequest $request, int $customer)
    {
        $validated = $request->validated();

        $record = Customer::where('merchant_id', $validated['merchant_id'])
            ->findOrFail($customer);

        $record->update($validated);

        return new CustomerResource($record->fresh());
    }

    public function destroy(Request $request, int $customer): JsonResponse
    {
        $validated = $request->validate([
            'merchant_id' => ['required', 'integer', 'exists:merchants,id'],
        ]);

        $record = Customer::where('merchant_id', $validated['merchant_id'])
            ->findOrFail($customer);

        if (
            $record->subscriptions()->exists() ||
            $record->usageEvents()->exists() ||
            $record->invoices()->exists()
        ) {
            return response()->json([
                'success' => false,
                'message' => 'Customer has existing records and cannot be deleted.',
            ], 422);
        }

        $record->delete();

        return response()->json([
            'success' => true,
            'message' => 'Customer deleted successfully.',
        ]);
    }
}
