<?php

declare(strict_types=1);

namespace App\Payment\Domain\Exception;

use App\Payment\Domain\Specification\PaymentCanBeCreatedSpecification;
use App\Shared\Domain\ValueObject\OrderId;
use App\Shared\Domain\ValueObject\PaymentId;
use DomainException;

class PaymentSpecificationNotSatisfiedException extends DomainException
{
    public static function create(
        PaymentId $paymentId,
        OrderId $orderId,
        PaymentCanBeCreatedSpecification $paymentCanBeCreatedSpecification
    ): self {
        return new self(sprintf(
            'Payment specification %s not satisfied for payment %s and order %s',
            get_class($paymentCanBeCreatedSpecification),
            $paymentId->getValue(),
            $orderId->getValue(),
        ));
    }
}
