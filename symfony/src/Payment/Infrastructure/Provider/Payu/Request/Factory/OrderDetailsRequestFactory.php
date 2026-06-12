<?php

declare(strict_types=1);

namespace App\Payment\Infrastructure\Provider\Payu\Request\Factory;

use App\Payment\Infrastructure\Provider\Payu\Credentials;
use App\Payment\Infrastructure\Provider\Payu\Request\OrderDetailsRequest;

readonly class OrderDetailsRequestFactory
{
    public function create(Credentials $credentials, string $orderId): OrderDetailsRequest
    {
        return new OrderDetailsRequest(
            $credentials,
            $orderId,
        );
    }
}
