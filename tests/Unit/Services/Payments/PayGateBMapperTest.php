<?php

namespace Tests\Unit\Services\Payments;

use App\Enums\PaymentStatus;
use App\Services\Payments\Mappers\PayGateBMapper;
use PHPUnit\Framework\TestCase;

class PayGateBMapperTest extends TestCase
{
    public function test_map_create_returns_normalized_dto(): void
    {
        $dto = PayGateBMapper::mapCreate([
            'id' => 'b-777',
            'redirect_url' => 'https://paygate-b.test/checkout/b-777',
            'state' => 'created',
        ]);

        $this->assertSame('b-777', $dto->externalId);
        $this->assertSame(PaymentStatus::Pending, $dto->status);
        $this->assertSame('https://paygate-b.test/checkout/b-777', $dto->paymentUrl);
    }

    public function test_state_mapping_covers_all_known_values(): void
    {
        $cases = [
            'created' => PaymentStatus::Pending,
            'success' => PaymentStatus::Success,
            'error' => PaymentStatus::Failed,
        ];

        foreach ($cases as $apiState => $expected) {
            $dto = PayGateBMapper::mapCallback(['id' => 'b-1', 'state' => $apiState]);
            $this->assertSame($expected, $dto->status, "Mapping failed for [{$apiState}]");
        }
    }

    public function test_unknown_state_falls_back_to_pending(): void
    {
        $dto = PayGateBMapper::mapCallback(['id' => 'b-1', 'state' => 'zzz']);
        $this->assertSame(PaymentStatus::Pending, $dto->status);
    }
}
