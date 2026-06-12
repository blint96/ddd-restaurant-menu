<?php

declare(strict_types=1);

namespace App\Payment\Application\ReadModel;

readonly class OrderReadModel
{
    public function __construct(
        private string $orderId,
        private string $status,
        private string $clientToken,
        private int $configSetId,
        private int $grandTotal,
    ) {
    }

    public function getOrderId(): string
    {
        return $this->orderId;
    }

    public function getStatus(): string
    {
        return $this->status;
    }

    public function getGrandTotal(): int
    {
        return $this->grandTotal;
    }

    public function getClientToken(): string
    {
        return $this->clientToken;
    }

    public function getConfigSetId(): int
    {
        return $this->configSetId;
    }
}
