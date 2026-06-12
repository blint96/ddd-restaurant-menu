<?php

declare(strict_types=1);

namespace App\Payment\Infrastructure\Provider\Payu\Client;

use App\Payment\Infrastructure\Provider\Payu\Request\OrderDetailsRequest;
use App\Payment\Infrastructure\Provider\Payu\Response\Factory\OrderDetailsResponseFactory;
use App\Payment\Infrastructure\Provider\Payu\Response\OrderDetailsResponse;
use Symfony\Contracts\HttpClient\HttpClientInterface;

class OrderDetailsClient extends PayuClient
{
    public function __construct(
        private readonly OrderDetailsResponseFactory $orderDetailsResponseFactory,
        protected HttpClientInterface $httpClient,
    ) {
        parent::__construct($this->httpClient);
    }

    public function getOrderDetails(string $accessToken, OrderDetailsRequest $request): OrderDetailsResponse
    {
        $response = $this->httpClient->request(
            self::HTTP_GET,
            $request->getUrl(),
            [
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => sprintf('Bearer %s', $accessToken),
                ],
            ]
        );

        /** @var array $body */
        $body = json_decode($response->getContent(false), true);
        $firstEntry = reset($body['orders']);

        return $this->orderDetailsResponseFactory->create(
            $firstEntry['orderId'],
            $firstEntry['extOrderId'],
            $firstEntry['status'],
        );
    }
}
