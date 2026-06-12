<?php

declare(strict_types=1);

namespace App\Payment\Domain;

use App\Shared\Domain\ValueObject\PaymentId;

interface PaymentRepositoryInterface
{
    public function persist(Payment $payment): void;

    public function getById(PaymentId $paymentId): Payment;
}
