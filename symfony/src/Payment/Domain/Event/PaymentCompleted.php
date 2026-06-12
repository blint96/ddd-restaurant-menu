<?php

declare(strict_types=1);

namespace App\Payment\Domain\Event;

use App\Shared\Domain\Event\Event;
use App\Shared\Domain\ValueObject\OrderId;
use App\Shared\Domain\ValueObject\PaymentId;

class PaymentCompleted extends Event
{
    public function __construct(
        private PaymentId $paymentId,
        private OrderId $orderId,
    ) {
    }

    public function getPaymentId(): PaymentId
    {
        return $this->paymentId;
    }

    public function getOrderId(): OrderId
    {
        return $this->orderId;
    }
}
