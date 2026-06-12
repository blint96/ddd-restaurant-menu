<?php

declare(strict_types=1);

namespace App\Payment\Infrastructure\Provider\Payu\Authorize;

use App\Payment\Infrastructure\Provider\Payu\Client\Factory\ClientFactory;
use App\Payment\Infrastructure\Provider\Payu\Credentials;
use App\Payment\Infrastructure\Provider\Payu\Service\RequestFactoryService;

readonly class AuthorizeTokenService
{
    public function __construct(
        private RequestFactoryService $requestFactoryService,
        private ClientFactory $clientFactory,
    ) {
    }

    // TODO: redis stored tokens (BUT PER RESTAURANT)
    public function getToken(Credentials $credentials): string
    {
        $authorizeResponse = $this->clientFactory->createAuthorizeClient()->authorize(
            $this->requestFactoryService->getAuthorizeRequestFactory()->create($credentials),
        );

        return $authorizeResponse->getAccessToken();
    }
}
