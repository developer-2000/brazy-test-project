<?php

namespace App\Services\Payments\Mappers;

use App\Enums\PaymentStatus;
use App\Services\Payments\DTO\CallbackResultDTO;
use App\Services\Payments\DTO\PaymentResponseDTO;

class PayGateAMapper
{
    /**
     * Преобразует ответ PayGateA на создание платежа в нормализованный PaymentResponseDTO.
     */
    public static function mapCreate(array $data): PaymentResponseDTO
    {
        return new PaymentResponseDTO(
            externalId: $data['payment_id'],
            status: self::mapStatus($data['status']),
            paymentUrl: $data['payment_url'],
        );
    }

    /**
     * Преобразует payload callback PayGateA в нормализованный CallbackResultDTO.
     */
    public static function mapCallback(array $data): CallbackResultDTO
    {
        return new CallbackResultDTO(
            externalId: $data['payment_id'],
            status: self::mapStatus($data['status']),
        );
    }

    /**
     * Маппит провайдер-специфичный статус PayGateA в доменный PaymentStatus.
     */
    private static function mapStatus(string $status): PaymentStatus
    {
        return match ($status) {
            'new' => PaymentStatus::Pending,
            'paid' => PaymentStatus::Success,
            'rejected' => PaymentStatus::Failed,
            default => PaymentStatus::Pending,
        };
    }
}
