<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreSubscriptionRequest;
use App\Http\Resources\SubscriptionResource;
use App\Models\Subscription;
use App\Services\SubscriptionService;
use Illuminate\Http\Request;

class SubscriptionController extends Controller
{
    public function index(Request $request)
    {
        $validated = $request->validate([
            'merchant_id' => ['required', 'integer', 'exists:merchants,id'],
        ]);

        $subscriptions = Subscription::where(
            'merchant_id',
            $validated['merchant_id']
        )
            ->with(['customer', 'plan'])
            ->latest()
            ->paginate(10);

        return SubscriptionResource::collection($subscriptions);
    }

    public function store(
        StoreSubscriptionRequest $request,
        SubscriptionService $service
    ) {
        $subscription = $service->create($request->validated());

        return (new SubscriptionResource($subscription))
            ->response()
            ->setStatusCode(201);
    }

    public function show(Request $request, int $subscription)
    {
        $validated = $request->validate([
            'merchant_id' => ['required', 'integer', 'exists:merchants,id'],
        ]);

        $record = Subscription::where(
            'merchant_id',
            $validated['merchant_id']
        )
            ->with(['customer', 'plan', 'histories'])
            ->findOrFail($subscription);

        return new SubscriptionResource($record);
    }
}
