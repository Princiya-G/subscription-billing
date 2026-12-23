<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreUsageRequest;
use App\Services\UsageService;
use Illuminate\Http\Request;

class UsageController extends Controller
{
    protected UsageService $usageService;

    public function __construct(UsageService $usageService)
    {
        $this->usageService = $usageService;
    }

    public function store(StoreUsageRequest $request)
    {
        $idempotencyKey = $request->header('Idempotency-Key');

        if (!$idempotencyKey) {
            return response()->json([
                'success' => false,
                'message' => 'Idempotency-Key header is required.',
            ], 422);
        }

        if (strlen($idempotencyKey) > 150) {
            return response()->json([
                'success' => false,
                'message' => 'Idempotency-Key must not exceed 150 characters.',
            ], 422);
        }

        $result = $this->usageService->record(
            $request->validated(),
            $idempotencyKey
        );

        return response()->json($result, 200);
    }
}
