<?php

namespace App\Services\Payments\Providers;

use App\Services\Payments\DTO\CallbackResultDTO;
use App\Services\Payments\DTO\CreatePaymentDTO;
use App\Services\Payments\DTO\PaymentResponseDTO;
use App\Services\Payments\Mappers\PayGateAMapper;
use App\Services\Payments\Providers\Contracts\PaymentProviderInterface;

class PayGateAProvider implements PaymentProviderInterface
{
    /**
     * Создаёт платёж в PayGateA. В тестовой реализации возвращает mock-ответ
     */
    public function createPayment(CreatePaymentDTO $dto): PaymentResponseDTO
    {
        return PayGateAMapper::mapCreate([
            'payment_id' => 'a-' . random_int(100000, 999999),
            'payment_url' => 'https://paygate-a.test/pay/' . uniqid(),
            'status' => 'new',
        ]);
    }

    /**
     * Парсит payload входящего callback PayGateA через PayGateAMapper.
     */
    public function handleCallback(array $payload): CallbackResultDTO
    {
        return PayGateAMapper::mapCallback($payload);
    }
}
