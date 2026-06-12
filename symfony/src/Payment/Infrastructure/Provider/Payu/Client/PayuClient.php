<?php

declare(strict_types=1);

namespace App\Payment\Infrastructure\Provider\Payu\Client;

use Symfony\Contracts\HttpClient\HttpClientInterface;

abstract class PayuClient
{
    public const string HTTP_GET = 'GET';
    public const string HTTP_POST = 'POST';

    public function __construct(protected HttpClientInterface $httpClient) {
    }
}
