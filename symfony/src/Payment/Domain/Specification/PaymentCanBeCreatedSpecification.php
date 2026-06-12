<?php

namespace App\Payment\Domain\Specification;

use App\Shared\Domain\ValueObject\OrderId;

interface PaymentCanBeCreatedSpecification
{
    public function isSatisfiedBy(OrderId $orderId): bool;
}
