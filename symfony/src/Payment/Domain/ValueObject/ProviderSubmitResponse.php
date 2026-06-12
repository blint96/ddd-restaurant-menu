<?php

declare(strict_types=1);

namespace App\Payment\Domain\ValueObject;

readonly class ProviderSubmitResponse
{
    private function __construct(
        private ProviderTransactionId $providerTransactionId,
        private PaymentUrl            $paymentRedirectUrl,
    ) {
    }

    public static function create(ProviderTransactionId $providerTransactionId, PaymentUrl $paymentRedirectUrl): self
    {
        return new self(
            $providerTransactionId,
            $paymentRedirectUrl,
        );
    }

    public function getProviderTransactionId(): ProviderTransactionId
    {
        return $this->providerTransactionId;
    }

    public function getPaymentRedirectUrl(): PaymentUrl
    {
        return $this->paymentRedirectUrl;
    }
}
