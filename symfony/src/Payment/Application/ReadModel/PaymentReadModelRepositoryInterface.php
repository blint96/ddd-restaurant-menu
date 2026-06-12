<?php

declare(strict_types=1);

namespace App\Payment\Application\ReadModel;

use App\Shared\Domain\ValueObject\PaymentId;

interface PaymentReadModelRepositoryInterface
{
    public function getById(PaymentId $paymentId): PaymentReadModel;
}
