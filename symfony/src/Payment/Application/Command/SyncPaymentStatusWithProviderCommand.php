<?php

declare(strict_types=1);

namespace App\Payment\Application\Command;

use App\Shared\Domain\Command\Command;
use App\Shared\Domain\ValueObject\PaymentId;

readonly class SyncPaymentStatusWithProviderCommand extends Command
{
    public function __construct(
        private PaymentId $paymentId,
    ) {
    }

    public function getPaymentId(): PaymentId
    {
        return $this->paymentId;
    }
}
