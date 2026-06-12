<?php

declare(strict_types=1);

namespace App\Payment\Infrastructure\Provider\Payu\Request;

use App\Payment\Infrastructure\Provider\Payu\Credentials;

class OrderDetailsRequest extends PayuRequest
{
    private const string ENDPOINT = 'api/v2_1/orders/%s';

    public function __construct(
        private readonly Credentials $credentials,
        private readonly string $orderId
    ) {
    }

    public function getUrl(): string
    {
        return sprintf(
            '%s%s',
            $this->credentials->getApiUrl(),
            sprintf(
                self::ENDPOINT,
                $this->orderId,
            ),
        );
    }

    public function toArray(): array
    {
        return [];
    }
}
