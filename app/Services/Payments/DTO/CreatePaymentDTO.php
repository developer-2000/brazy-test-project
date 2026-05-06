<?php

namespace App\Services\Payments\DTO;

readonly class CreatePaymentDTO
{
    public function __construct(
        public string $provider,
        public float $amount,
        public string $currency,
        public string $orderId,
    ) {}

    /**
     * Собирает DTO из валидированных данных POST /api/payments.
     */
    public static function fromRequest(array $data): self
    {
        return new self(
            provider: $data['provider'],
            amount: (float) $data['amount'],
            currency: $data['currency'],
            orderId: $data['order_id'],
        );
    }
}
