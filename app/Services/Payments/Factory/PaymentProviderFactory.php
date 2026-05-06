<?php

namespace App\Services\Payments\Factory;

use App\Services\Payments\Providers\Contracts\PaymentProviderInterface;
use InvalidArgumentException;

class PaymentProviderFactory
{
    /**
     * Возвращает реализацию PaymentProviderInterface по строковому ключу провайдера.
     */
    public function make(string $provider): PaymentProviderInterface
    {
        $class = config("payments.providers.{$provider}.class");

        if (!is_string($class) || !class_exists($class)) {
            throw new InvalidArgumentException("Unknown provider [{$provider}]");
        }

        return app($class);
    }
}
