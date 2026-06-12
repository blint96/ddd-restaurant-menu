<?php

declare(strict_types=1);

namespace App\Payment\Infrastructure\Provider\Payu\Request\Factory;

use App\Payment\Infrastructure\Provider\Payu\Credentials;
use App\Payment\Infrastructure\Provider\Payu\Request\AuthorizeRequest;

readonly class AuthorizeRequestFactory
{
    public function create(Credentials $credentials): AuthorizeRequest
    {
        return new AuthorizeRequest($credentials);
    }
}
