<?php

declare(strict_types=1);

namespace App\Payment\Infrastructure\Provider\Payu\Response\Factory;

use App\Payment\Infrastructure\Provider\Payu\Response\CreateOrderResponse;

readonly class CreateOrderResponseFactory
{
    public function create(string $redirectUrl, string $orderId, string $extOrderId): CreateOrderResponse
    {
        return new CreateOrderResponse(
            $redirectUrl,
            $orderId,
            $extOrderId,
        );
    }
}
