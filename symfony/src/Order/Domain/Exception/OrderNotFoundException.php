<?php

declare(strict_types=1);

namespace App\Order\Domain\Exception;

use App\Shared\Domain\ValueObject\OrderId;
use DomainException;

class OrderNotFoundException extends DomainException
{
    public static function create(OrderId $orderId): self
    {
        return new self(sprintf('Order not found for ID: %s', $orderId->getValue()));
    }
}
