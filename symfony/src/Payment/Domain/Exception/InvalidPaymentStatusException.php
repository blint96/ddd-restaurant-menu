<?php

declare(strict_types=1);

namespace App\Payment\Domain\Exception;

use App\Payment\Domain\ValueObject\Status;
use App\Shared\Domain\ValueObject\PaymentId;
use DomainException;

class InvalidPaymentStatusException extends DomainException
{
    public static function createForStatus(Status $status, PaymentId $paymentId): self
    {
        return new self(sprintf(
            'Invalid payment status: %s for payment %s',
            $status->toString(),
            $paymentId->getValue(),
        ));
    }
}
