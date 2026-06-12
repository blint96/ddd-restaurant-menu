<?php

declare(strict_types=1);

namespace App\Order\Domain\Exception;

use App\Order\Domain\ValueObject\OrderStatus;
use App\Shared\Domain\ValueObject\OrderId;
use DomainException;

class InvalidOrderStatusException extends DomainException
{
    public static function createForStatus(OrderStatus $status, OrderId $orderId): self
    {
        return new self(sprintf(
            'Invalid status: %s for order %s',
            $status->toString(),
            $orderId->getValue(),
        ));
    }
}
