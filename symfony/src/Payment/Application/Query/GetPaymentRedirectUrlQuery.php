<?php

declare(strict_types=1);

namespace App\Payment\Application\Query;

use App\Shared\Domain\Query\Query;
use App\Shared\Domain\ValueObject\PaymentId;

final class GetPaymentRedirectUrlQuery extends Query
{
    public function __construct(private readonly PaymentId $paymentId) {
    }

    public function getPaymentId(): PaymentId
    {
        return $this->paymentId;
    }
}
