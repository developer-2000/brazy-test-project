<?php

namespace App\Services\Payments\Mappers;

use App\Enums\PaymentStatus;
use App\Services\Payments\DTO\CallbackResultDTO;
use App\Services\Payments\DTO\PaymentResponseDTO;

class PayGateBMapper
{
    /**
     * Преобразует ответ PayGateB на создание платежа в нормализованный PaymentResponseDTO.
     */
    public static function mapCreate(array $data): PaymentResponseDTO
    {
        return new PaymentResponseDTO(
            externalId: $data['id'],
            status: self::mapStatus($data['state']),
            paymentUrl: $data['redirect_url'],
        );
    }

    /**
     * Преобразует payload callback PayGateB в нормализованный CallbackResultDTO.
     */
    public static function mapCallback(array $data): CallbackResultDTO
    {
        return new CallbackResultDTO(
            externalId: $data['id'],
            status: self::mapStatus($data['state']),
        );
    }

    /**
     * Маппит провайдер-специфичный state PayGateB в доменный PaymentStatus.
     */
    private static function mapStatus(string $state): PaymentStatus
    {
        return match ($state) {
            'created' => PaymentStatus::Pending,
            'success' => PaymentStatus::Success,
            'error' => PaymentStatus::Failed,
            default => PaymentStatus::Pending,
        };
    }
}
