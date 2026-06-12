<?php

declare(strict_types=1);

namespace App\Payment\Infrastructure\Provider\Payu\Request;

use App\Payment\Infrastructure\Provider\Payu\Credentials;
use App\Shared\Domain\ValueObject\Money;
use App\Shared\Domain\ValueObject\PaymentId;

class CreateOrderRequest extends PayuRequest
{
    private const string ENDPOINT = 'api/v2_1/orders';

    public function __construct(
        private readonly Credentials $credentials,
        private readonly Money $totalAmount,
        private readonly PaymentId $paymentId,
        private readonly string $buyerEmail,
        private readonly string $callbackUrl,
        private readonly string $notifyUrl,
    ) {
    }

    public function getUrl(): string
    {
        return sprintf(
            '%s%s',
            $this->credentials->getApiUrl(),
            self::ENDPOINT,
        );
    }

    public function toArray(): array
    {
        return [
            'merchantPosId' => $this->credentials->getClientId(),
            'customerIp' => '127.0.0.1',
            'continueUrl' => $this->callbackUrl,
            'notifyUrl' => $this->notifyUrl,
            'currencyCode' => 'PLN',
            'totalAmount' => $this->totalAmount->getCents(),
            'extOrderId' => $this->paymentId->getValue(),
            'description' => sprintf('Order %s', $this->paymentId->getValue()),
            'buyer' => [
                'email' => $this->buyerEmail,
            ],
            /** @see https://developers.payu.com/europe/pl/docs/services/marketplace/integration/#marketplace-order-request */
            /*'shoppingCarts' => [
                [
                    'extCustomerId'
                ]
            ]*/
        ];
    }
}
