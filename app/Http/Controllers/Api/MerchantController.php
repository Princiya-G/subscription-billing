<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreMerchantRequest;
use App\Http\Resources\MerchantResource;
use App\Models\Merchant;
use Illuminate\Http\Request;

class MerchantController extends Controller
{
    public function index()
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

    public function show(Merchant $merchant)
    {
        return new MerchantResource($merchant);
    }

    public function update(
        StoreMerchantRequest $request,
        Merchant $merchant
    ) {
        $merchant->update($request->validated());

        return new MerchantResource($merchant->fresh());
    }

    public function destroy(Merchant $merchant)
    {
        $merchant->delete();

        return response()->json([
            'success' => true,
            'message' => 'Merchant deleted successfully'
        ]);
    }
}
