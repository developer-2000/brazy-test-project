<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\CreatePaymentRequest;
use App\Http\Resources\PaymentResource;
use App\Models\Payment;
use App\Services\Payments\DTO\CreatePaymentDTO;
use App\Services\Payments\PaymentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class PaymentController extends Controller
{
    public function __construct(
        private readonly PaymentService $service,
    ) {}

    /**
     * Возвращает платежи с опциональным фильтром по провайдеру.
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        $providerFilter = $request->string('provider')->toString();

        $payments = Payment::query()
            ->when($providerFilter !== '', fn ($q) => $q->forProvider($providerFilter))
            ->get();

        return PaymentResource::collection($payments);
    }

    /**
     * Создаёт платёж в выбранной платёжной системе
     */
    public function store(CreatePaymentRequest $request): JsonResponse
    {
        $dto = CreatePaymentDTO::fromRequest($request->validated());
        $payment = $this->service->create($dto);

        return PaymentResource::make($payment)
            ->response()
            ->setStatusCode(201);
    }

    /**
     * Возвращает один платёж по id
     */
    public function show(Payment $payment): PaymentResource
    {
        return PaymentResource::make($payment);
    }
}
