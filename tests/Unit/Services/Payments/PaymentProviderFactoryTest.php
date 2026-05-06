<?php

namespace Tests\Unit\Services\Payments;

use App\Services\Payments\Factory\PaymentProviderFactory;
use App\Services\Payments\Providers\Contracts\PaymentProviderInterface;
use App\Services\Payments\Providers\PayGateAProvider;
use App\Services\Payments\Providers\PayGateBProvider;
use InvalidArgumentException;
use Tests\TestCase;

class PaymentProviderFactoryTest extends TestCase
{
    public function test_resolves_paygate_a_to_concrete_class(): void
    {
        $instance = (new PaymentProviderFactory())->make('paygate_a');

        $this->assertInstanceOf(PayGateAProvider::class, $instance);
        $this->assertInstanceOf(PaymentProviderInterface::class, $instance);
    }

    public function test_resolves_paygate_b_to_concrete_class(): void
    {
        $instance = (new PaymentProviderFactory())->make('paygate_b');

        $this->assertInstanceOf(PayGateBProvider::class, $instance);
        $this->assertInstanceOf(PaymentProviderInterface::class, $instance);
    }

    public function test_throws_invalid_argument_for_unknown_provider(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Unknown provider [paygate_c]');

        (new PaymentProviderFactory())->make('paygate_c');
    }
}
