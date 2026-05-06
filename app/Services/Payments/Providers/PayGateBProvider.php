<?php

namespace App\Services\Payments\Providers;

use App\Services\Payments\DTO\CallbackResultDTO;
use App\Services\Payments\DTO\CreatePaymentDTO;
use App\Services\Payments\DTO\PaymentResponseDTO;
use App\Services\Payments\Mappers\PayGateBMapper;
use App\Services\Payments\Providers\Contracts\PaymentProviderInterface;

class PayGateBProvider implements PaymentProviderInterface
{
    /**
     * Создаёт платёж в PayGateB. В тестовой реализации возвращает mock-ответ
     */
    public function createPayment(CreatePaymentDTO $dto): PaymentResponseDTO
    {
        return PayGateBMapper::mapCreate([
            'id' => 'b-' . random_int(100000, 999999),
            'redirect_url' => 'https://paygate-b.test/checkout/' . uniqid(),
            'state' => 'created',
        ]);
    }

    /**
     * Парсит payload входящего callback PayGateB через PayGateBMapper.
     */
    public function handleCallback(array $payload): CallbackResultDTO
    {
        return PayGateBMapper::mapCallback($payload);
    }
}
