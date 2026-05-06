<?php

namespace Tests\Unit\Services\Payments;

use App\Enums\PaymentStatus;
use App\Services\Payments\Mappers\PayGateAMapper;
use PHPUnit\Framework\TestCase;

class PayGateAMapperTest extends TestCase
{
    public function test_map_create_returns_normalized_dto(): void
    {
        $dto = PayGateAMapper::mapCreate([
            'payment_id' => 'a-100500',
            'payment_url' => 'https://paygate-a.test/pay/a-100500',
            'status' => 'new',
        ]);

        $this->assertSame('a-100500', $dto->externalId);
        $this->assertSame(PaymentStatus::Pending, $dto->status);
        $this->assertSame('https://paygate-a.test/pay/a-100500', $dto->paymentUrl);
    }

    public function test_status_mapping_covers_all_known_values(): void
    {
        $cases = [
            'new' => PaymentStatus::Pending,
            'paid' => PaymentStatus::Success,
            'rejected' => PaymentStatus::Failed,
        ];

        foreach ($cases as $apiStatus => $expected) {
            $dto = PayGateAMapper::mapCallback(['payment_id' => 'a-1', 'status' => $apiStatus]);
            $this->assertSame($expected, $dto->status, "Mapping failed for [{$apiStatus}]");
        }
    }

    public function test_unknown_status_falls_back_to_pending(): void
    {
        $dto = PayGateAMapper::mapCallback(['payment_id' => 'a-1', 'status' => 'completely-unknown']);
        $this->assertSame(PaymentStatus::Pending, $dto->status);
    }
}
