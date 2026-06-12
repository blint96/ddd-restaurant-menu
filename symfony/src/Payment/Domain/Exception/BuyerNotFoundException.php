<?php

declare(strict_types=1);

namespace App\Payment\Domain\Exception;

use App\Shared\Domain\ValueObject\PaymentId;
use DomainException;

class BuyerNotFoundException extends DomainException
{
    public static function create(PaymentId $paymentId): self
    {
        return new self(sprintf('Buyer not found for payment ID: %s', $paymentId->getValue()));
    }
}
