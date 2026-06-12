<?php

declare(strict_types=1);

namespace App\Payment\Application\Exception;

use App\Shared\Domain\ValueObject\PaymentId;
use RuntimeException;

class PaymentNotFoundException extends RuntimeException
{
    public static function forId(PaymentId $paymentId): self
    {
        return new self(sprintf('Payment with ID %s was not found.', $paymentId->getValue()));
    }
}
