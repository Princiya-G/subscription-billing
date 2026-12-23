<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ChangeSubscriptionPlanRequest;
use App\Http\Requests\StoreSubscriptionRequest;
use App\Http\Resources\SubscriptionResource;
use App\Models\Subscription;
use App\Services\SubscriptionService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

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
            'merchant_id' => [
                'required',
                'integer',
                'exists:merchants,id',
            ],
        ]);

        $record = Subscription::where(
            'merchant_id',
            $validated['merchant_id']
        )
            ->with([
                'customer',
                'plan',
                'histories.fromPlan',
                'histories.toPlan',
            ])
            ->findOrFail($subscription);

        return new SubscriptionResource($record);
    }

    public function changePlan(
        ChangeSubscriptionPlanRequest $request,
        int $subscription,
        SubscriptionService $service
    ) {
        $record = Subscription::where(
            'merchant_id',
            $request->validated('merchant_id')
        )->findOrFail($subscription);

        $updatedSubscription = $service->changePlan(
            $record,
            $request->validated()
        );

        return new SubscriptionResource($updatedSubscription);
    }

    /**
     * Cancel a subscription immediately or at the end of its billing period.
     */
    public function cancel(Request $request, int $subscription)
    {
        $validated = $request->validate([
            'merchant_id' => [
                'required',
                'integer',
                'exists:merchants,id',
            ],
            'cancel_at_period_end' => [
                'sometimes',
                'boolean',
            ],
        ]);

        $cancelAtPeriodEnd = (bool) (
            $validated['cancel_at_period_end'] ?? false
        );

        $record = DB::transaction(function () use (
            $validated,
            $subscription,
            $cancelAtPeriodEnd
        ) {
            $record = Subscription::where(
                'merchant_id',
                $validated['merchant_id']
            )
                ->lockForUpdate()
                ->findOrFail($subscription);

            if ($record->status !== 'active') {
                throw ValidationException::withMessages([
                    'subscription' => [
                        'Only active subscriptions can be cancelled.',
                    ],
                ]);
            }

            if ($cancelAtPeriodEnd) {

                $record->update([
                    'cancel_at_period_end' => true,
                    'ends_at' => $record->current_period_end,
                ]);

            } else {

                $record->update([
                    'status' => 'cancelled',
                    'cancel_at_period_end' => false,
                    'ends_at' => now(),
                ]);
            }

            return $record;
        });

        return new SubscriptionResource(
            $record->fresh()->load(['customer', 'plan'])
        );
    }

    /**
     * Reactivate a subscription scheduled for period-end cancellation.
     */
    public function reactivate(Request $request, int $subscription)
    {
        $validated = $request->validate([
            'merchant_id' => [
                'required',
                'integer',
                'exists:merchants,id',
            ],
        ]);

        $record = DB::transaction(function () use (
            $validated,
            $subscription
        ) {
            $record = Subscription::where(
                'merchant_id',
                $validated['merchant_id']
            )
                ->lockForUpdate()
                ->findOrFail($subscription);

            if (
                $record->status !== 'active' ||
                !$record->cancel_at_period_end
            ) {
                throw ValidationException::withMessages([
                    'subscription' => [
                        'Only subscriptions scheduled for cancellation can be reactivated.',
                    ],
                ]);
            }

            if (
                !$record->current_period_end ||
                Carbon::parse($record->current_period_end)
                    ->lessThanOrEqualTo(now())
            ) {
                throw ValidationException::withMessages([
                    'subscription' => [
                        'Subscription billing period has already ended.',
                    ],
                ]);
            }

            $record->update([
                'cancel_at_period_end' => false,
                'ends_at' => null,
            ]);

            return $record;
        });

        return new SubscriptionResource(
            $record->fresh()->load(['customer', 'plan'])
        );
    }
}
