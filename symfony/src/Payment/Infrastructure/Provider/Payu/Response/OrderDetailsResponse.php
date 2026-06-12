<?php

declare(strict_types=1);

namespace App\Payment\Infrastructure\Provider\Payu\Response;

readonly class OrderDetailsResponse
{
    public function __construct(
        private string $orderId,
        private string $extOrderId,
        private string $status,
    ) {
    }

    public function getOrderId(): string
    {
        return $this->orderId;
    }

    public function getExtOrderId(): string
    {
        return $this->extOrderId;
    }

    public function getStatus(): string
    {
        return $this->status;
    }
}
