<?php

declare(strict_types=1);

namespace App\Order\Application\ReadModel;

readonly class OrderReadModel
{
    public function __construct(
        private string $orderId,
        private string $status,
        private string $clientToken,
        private float $grandTotal,
        private int $numberOfPayments,
        private array $items,
    ) {
    }

    public function getClientToken(): string
    {
        return $this->clientToken;
    }

    public function toArray(): array
    {
        return [
            'orderId' => $this->orderId,
            'status' => $this->status,
            'grandTotal' => $this->grandTotal,
            'numberOfPayments' => $this->numberOfPayments,
            'items' => $this->items,
        ];
    }
}
