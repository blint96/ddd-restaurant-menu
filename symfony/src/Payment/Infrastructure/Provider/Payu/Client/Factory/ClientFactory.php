<?php

declare(strict_types=1);

namespace App\Payment\Infrastructure\Provider\Payu\Client\Factory;

use App\Payment\Infrastructure\Provider\Payu\Client\AuthorizeClient;
use App\Payment\Infrastructure\Provider\Payu\Client\CreateClient;
use App\Payment\Infrastructure\Provider\Payu\Client\OrderDetailsClient;
use App\Payment\Infrastructure\Provider\Payu\Response\Factory\AuthorizeResponseFactory;
use App\Payment\Infrastructure\Provider\Payu\Response\Factory\CreateOrderResponseFactory;
use App\Payment\Infrastructure\Provider\Payu\Response\Factory\OrderDetailsResponseFactory;
use Symfony\Contracts\HttpClient\HttpClientInterface;

readonly class ClientFactory
{
    public function __construct(
        private HttpClientInterface $httpClient,
        private AuthorizeResponseFactory $authorizeResponseFactory,
        private CreateOrderResponseFactory $createOrderResponseFactory,
        private OrderDetailsResponseFactory $transactionDetailsResponseFactory,
    ) {
    }

    public function createAuthorizeClient(): AuthorizeClient
    {
        return new AuthorizeClient(
            $this->authorizeResponseFactory,
            $this->httpClient,
        );
    }

    public function createCreateClient(): CreateClient
    {
        return new CreateClient(
            $this->createOrderResponseFactory,
            $this->httpClient,
        );
    }

    public function createOrderClient(): OrderDetailsClient
    {
        return new OrderDetailsClient(
            $this->transactionDetailsResponseFactory,
            $this->httpClient,
        );
    }
}
