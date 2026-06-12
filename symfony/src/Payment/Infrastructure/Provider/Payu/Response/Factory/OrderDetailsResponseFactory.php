<?php

declare(strict_types=1);

namespace App\Payment\Infrastructure\Provider\Payu\Response\Factory;

use App\Payment\Infrastructure\Provider\Payu\Response\OrderDetailsResponse;

readonly class OrderDetailsResponseFactory
{
    public function create(
        string $orderId,
        string $extOrderId,
        string $status,
    ): OrderDetailsResponse {
        return new OrderDetailsResponse(
            $orderId,
            $extOrderId,
            $status,
        );
    }
}
