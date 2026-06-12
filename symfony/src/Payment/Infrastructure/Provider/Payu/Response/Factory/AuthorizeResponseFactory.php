<?php

declare(strict_types=1);

namespace App\Payment\Infrastructure\Provider\Payu\Response\Factory;

use App\Payment\Infrastructure\Provider\Payu\Response\AuthorizeResponse;

readonly class AuthorizeResponseFactory
{
    public function create(string $accessToken, string $tokenType, int $expiresIn, string $grantType): AuthorizeResponse
    {
        return new AuthorizeResponse(
            $accessToken,
            $tokenType,
            $expiresIn,
            $grantType,
        );
    }
}
