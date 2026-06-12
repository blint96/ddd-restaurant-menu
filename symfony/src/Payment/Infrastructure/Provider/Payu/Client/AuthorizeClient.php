<?php

declare(strict_types=1);

namespace App\Payment\Infrastructure\Provider\Payu\Client;

use App\Payment\Infrastructure\Provider\Payu\Request\AuthorizeRequest;
use App\Payment\Infrastructure\Provider\Payu\Response\AuthorizeResponse;
use App\Payment\Infrastructure\Provider\Payu\Response\Factory\AuthorizeResponseFactory;
use Symfony\Contracts\HttpClient\HttpClientInterface;

class AuthorizeClient extends PayuClient
{
    public function __construct(
        private readonly AuthorizeResponseFactory $authorizeResponseFactory,
        protected HttpClientInterface $httpClient,
    ) {
        parent::__construct($this->httpClient);
    }

    public function authorize(AuthorizeRequest $request): AuthorizeResponse
    {
        $response = $this->httpClient->request(
            self::HTTP_POST,
            $request->getUrl(),
            ['query' => $request->toArray()]
        );

        /** @var array $body */
        $body = json_decode($response->getContent(), true);

        return $this->authorizeResponseFactory->create(
            $body['access_token'],
            $body['token_type'],
            (int) $body['expires_in'],
            $body['grant_type'],
        );
    }
}
