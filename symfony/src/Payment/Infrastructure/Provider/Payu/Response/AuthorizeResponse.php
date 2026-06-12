<?php

declare(strict_types=1);

namespace App\Payment\Infrastructure\Provider\Payu\Response;

readonly class AuthorizeResponse
{
    public function __construct(
        private string $accessToken,
        private string $tokenType,
        private int $expiresIn,
        private string $grantType,
    ) {
    }

    public function getAccessToken(): string
    {
        return $this->accessToken;
    }
}
