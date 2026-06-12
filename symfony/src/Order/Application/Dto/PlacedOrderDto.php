<?php

declare(strict_types=1);

namespace App\Order\Application\Dto;

use App\Shared\Domain\ValueObject\ClientToken;
use App\Shared\Domain\ValueObject\OrderId;

readonly class PlacedOrderDto
{
    public function __construct(
        private OrderId $orderId,
        private ClientToken $clientToken,
    ) {
    }

    public function getOrderIdAsString(): string
    {
        return $this->orderId->getValue();
    }

    public function getClientTokenAsString(): string
    {
        return $this->clientToken->getValue();
    }
}
