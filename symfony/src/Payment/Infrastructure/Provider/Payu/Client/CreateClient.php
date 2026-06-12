<?php

declare(strict_types=1);

namespace App\Payment\Infrastructure\Provider\Payu\Client;

use App\Payment\Infrastructure\Provider\Payu\Request\CreateOrderRequest;
use App\Payment\Infrastructure\Provider\Payu\Response\CreateOrderResponse;
use App\Payment\Infrastructure\Provider\Payu\Response\Factory\CreateOrderResponseFactory;
use Symfony\Contracts\HttpClient\HttpClientInterface;

class CreateClient extends PayuClient
{
    public function __construct(
        private readonly CreateOrderResponseFactory $createOrderResponseFactory,
        protected HttpClientInterface $httpClient,
    ) {
        parent::__construct($this->httpClient);
    }

    public function create(string $accessToken, CreateOrderRequest $request): CreateOrderResponse
    {
        $response = $this->httpClient->request(
            self::HTTP_POST,
            $request->getUrl(),
            [
                'json' => $request->toArray(),
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => sprintf('Bearer %s', $accessToken),
                ],
                'max_redirects' => 0,
            ]
        );

        /** @var array $body */
        $body = json_decode($response->getContent(false), true);

        return $this->createOrderResponseFactory->create(
            $body['redirectUri'],
            $body['orderId'],
            $body['extOrderId'],
        );
    }
}
