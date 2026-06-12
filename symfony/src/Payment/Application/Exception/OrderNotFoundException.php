<?php

declare(strict_types=1);

namespace App\Payment\Application\Exception;

use App\Shared\Domain\ValueObject\OrderId;
use RuntimeException;

class OrderNotFoundException extends RuntimeException
{
    public static function forId(OrderId $orderId): self
    {
        return new self(sprintf('Order with ID %s was not found.', $orderId->getValue()));
    }
}
