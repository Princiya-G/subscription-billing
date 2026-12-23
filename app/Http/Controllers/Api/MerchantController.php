<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreMerchantRequest;
use App\Http\Resources\MerchantResource;
use App\Models\Merchant;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class MerchantController extends Controller
{
    public function index(): AnonymousResourceCollection
    {
        return MerchantResource::collection(
            Merchant::latest()->paginate(10)
        );
    }

    public function store(StoreMerchantRequest $request)
    {
        $merchant = Merchant::create($request->validated());

        return (new MerchantResource($merchant))
            ->response()
            ->setStatusCode(201);
    }

    public function show(Merchant $merchant): MerchantResource
    {
        return new MerchantResource($merchant);
    }

    public function update(
        StoreMerchantRequest $request,
        Merchant $merchant
    ): MerchantResource {
        $merchant->update($request->validated());

        return new MerchantResource($merchant->fresh());
    }

    public function destroy(Merchant $merchant): JsonResponse
    {
        // Prevent deletion when merchant has existing business records.
        if (
            $merchant->customers()->exists() ||
            $merchant->subscriptions()->exists() ||
            $merchant->invoices()->exists()
        ) {
            return response()->json([
                'success' => false,
                'message' => 'Merchant has existing records and cannot be deleted.',
            ], 422);
        }

        $merchant->delete();

        return response()->json([
            'success' => true,
            'message' => 'Merchant deleted successfully.',
        ]);
    }
}
