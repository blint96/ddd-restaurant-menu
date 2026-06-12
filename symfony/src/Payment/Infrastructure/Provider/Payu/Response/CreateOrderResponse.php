<?php

declare(strict_types=1);

namespace App\Payment\Infrastructure\Provider\Payu\Response;

readonly class CreateOrderResponse
{
    public function __construct(
        private string $redirectUrl,
        private string $orderId,
        private string $extOrderId,
    ) {
    }

    public function getRedirectUrl(): string
    {
        return $this->redirectUrl;
    }

    public function getOrderId(): string
    {
        return $this->orderId;
    }
}
