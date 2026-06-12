<?php

declare(strict_types=1);

namespace App\Payment\Domain\Exception;

use App\Shared\Domain\ValueObject\PaymentId;
use DomainException;

class PaymentNotFoundException extends DomainException
{
    public static function create(PaymentId $paymentId): self
    {
        return new self(sprintf('Payment not found for ID: %s', $paymentId->getValue()));
    }
}
