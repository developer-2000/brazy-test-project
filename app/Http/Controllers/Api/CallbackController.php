<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\Payments\PaymentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use InvalidArgumentException;

class CallbackController extends Controller
{
    public function __construct(
        private readonly PaymentService $service,
    ) {}

    /**
     * Принимает callback от платёжной системы.
     */
    public function handle(string $provider, Request $request): JsonResponse
    {
        $normalized = str_replace('-', '_', $provider);

        try {
            $this->service->applyCallback($normalized, $request->all());
        } catch (InvalidArgumentException $e) {
            return response()->json(['error' => $e->getMessage()], 400);
        }

        return response()->json(['ok' => true]);
    }
}
