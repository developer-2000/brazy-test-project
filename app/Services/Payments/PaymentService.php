<?php

namespace App\Services\Payments;

use App\Models\Payment;
use App\Services\Payments\DTO\CreatePaymentDTO;
use App\Services\Payments\Factory\PaymentProviderFactory;
use Illuminate\Support\Facades\DB;

class PaymentService
{
    public function __construct(
        private readonly PaymentProviderFactory $factory,
    ) {}

    /**
     * Создаёт платёж в выбранной платёжной системе и сохраняет нормализованный результат в БД.
     */
    public function create(CreatePaymentDTO $dto): Payment
    {
        $provider = $this->factory->make($dto->provider);
        $response = $provider->createPayment($dto);

        return Payment::create([
            'provider' => $dto->provider,
            'order_id' => $dto->orderId,
            'external_id' => $response->externalId,
            'amount' => $dto->amount,
            'currency' => $dto->currency,
            'status' => $response->status,
            'payment_url' => $response->paymentUrl,
        ]);
    }

    /**
     * Применяет входящий callback платёжной системы: разбирает payload через провайдера
     */
    public function applyCallback(string $provider, array $payload): Payment
    {
        $providerInstance = $this->factory->make($provider);
        $result = $providerInstance->handleCallback($payload);

        return DB::transaction(function () use ($provider, $result) {
            $payment = Payment::query()
                ->forProvider($provider)
                ->where('external_id', $result->externalId)
                ->lockForUpdate()
                ->firstOrFail();

            $payment->update(['status' => $result->status]);

            return $payment;
        });
    }
}
