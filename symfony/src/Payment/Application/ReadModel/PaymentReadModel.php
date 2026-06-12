<?php

declare(strict_types=1);

namespace App\Payment\Application\ReadModel;

use App\Payment\Domain\ValueObject\PaymentUrl;
use App\Payment\Domain\ValueObject\Status;
use App\Shared\Domain\ValueObject\Money;
use App\Shared\Domain\ValueObject\PaymentId;

readonly class PaymentReadModel
{
    public function __construct(
        private PaymentId $paymentId,
        private Status $status,
        private Money $grandTotal,
        private PaymentUrl $paymentRedirectUrl,
        private ?PaymentUrl $paymentBackUrl,
    ) {
    }

    public function getPaymentId(): PaymentId
    {
        return $this->paymentId;
    }

    public function getStatus(): Status
    {
        return $this->status;
    }

    public function getGrandTotal(): Money
    {
        return $this->grandTotal;
    }

    public function getPaymentRedirectUrl(): PaymentUrl
    {
        return $this->paymentRedirectUrl;
    }

    public function getPaymentBackUrl(): ?PaymentUrl
    {
        return $this->paymentBackUrl;
    }
}
