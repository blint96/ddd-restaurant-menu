<?php

declare(strict_types=1);

namespace App\Payment\Infrastructure\Provider\Payu;

readonly class Credentials
{
    public function __construct(
        private string $apiUrl,
        private string $clientId,
        private string $clientSecret,
        private string $secondKey,
    ) {
    }

    public function getApiUrl(): string
    {
        return $this->apiUrl;
    }

    public function getClientId(): string
    {
        return $this->clientId;
    }

    public function getClientSecret(): string
    {
        return $this->clientSecret;
    }

    public function getSecondKey(): string
    {
        return $this->secondKey;
    }
}
