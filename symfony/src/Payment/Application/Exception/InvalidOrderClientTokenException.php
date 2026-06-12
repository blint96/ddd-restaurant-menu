<?php

declare(strict_types=1);

namespace App\Payment\Application\Exception;

use App\Shared\Domain\ValueObject\ClientToken;
use App\Shared\Domain\ValueObject\OrderId;
use RuntimeException;

class InvalidOrderClientTokenException extends RuntimeException
{
    public static function create(OrderId $orderId, ClientToken $clientToken): self
    {
        return new self(sprintf(
            'Client token %s invalid for order %s',
            $clientToken->getValue(),
            $orderId->getValue(),
        ));
    }
}
