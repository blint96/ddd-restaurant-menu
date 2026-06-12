<?php

declare(strict_types=1);

namespace App\Payment\Infrastructure\Provider\Payu\Request\Factory;

use App\Payment\Domain\Payment;
use App\Payment\Infrastructure\Provider\Payu\Credentials;
use App\Payment\Infrastructure\Provider\Payu\Request\CreateOrderRequest;
use App\Payment\Infrastructure\Provider\Payu\UrlProvider;

readonly class CreateOrderRequestFactory
{
    public function __construct(private UrlProvider $urlProvider) {
    }

    public function create(Credentials $credentials, Payment $payment): CreateOrderRequest
    {
        return new CreateOrderRequest(
            $credentials,
            $payment->getGrandTotal(),
            $payment->getPaymentId(),
            $payment->getBuyer()->getEmail()->getValue(),
            $this->urlProvider->getCallbackUrl($payment->getPaymentId()),
            $this->urlProvider->getNotifyUrl($payment->getPaymentId()),
        );
    }
}
