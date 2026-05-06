<?php

use App\Services\Payments\Providers\PayGateAProvider;
use App\Services\Payments\Providers\PayGateBProvider;

return [
    'providers' => [
        'paygate_a' => [
            'class' => PayGateAProvider::class,
        ],
        'paygate_b' => [
            'class' => PayGateBProvider::class,
        ],
    ],
];
