<?php

declare(strict_types=1);

namespace App\Payment\Infrastructure\Provider\Payu\Request;

use App\Payment\Infrastructure\Provider\Payu\Credentials;

class AuthorizeRequest extends PayuRequest
{
    private const string ENDPOINT = 'pl/standard/user/oauth/authorize';

    public function __construct(private readonly Credentials $credentials) {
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
            'grant_type' => 'client_credentials',
            'client_id' => $this->credentials->getClientId(),
            'client_secret' => $this->credentials->getClientSecret(),
        ];
    }
}
