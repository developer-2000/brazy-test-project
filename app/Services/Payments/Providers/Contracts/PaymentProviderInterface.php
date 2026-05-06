<?php

namespace App\Services\Payments\Providers\Contracts;

use App\Services\Payments\DTO\CallbackResultDTO;
use App\Services\Payments\DTO\CreatePaymentDTO;
use App\Services\Payments\DTO\PaymentResponseDTO;

interface PaymentProviderInterface
{
    /**
     * Создаёт платёж у конкретной платёжной системы и возвращает нормализованный ответ.
     */
    public function createPayment(CreatePaymentDTO $dto): PaymentResponseDTO;

    /**
     * Парсит payload входящего callback провайдера и возвращает нормализованный результат
     */
    public function handleCallback(array $payload): CallbackResultDTO;
}
