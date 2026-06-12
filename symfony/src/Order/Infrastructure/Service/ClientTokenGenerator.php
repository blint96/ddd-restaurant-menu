<?php

declare(strict_types=1);

namespace App\Order\Infrastructure\Service;

use App\Order\Domain\Service\ClientTokenGeneratorInterface;
use App\Shared\Domain\ValueObject\ClientToken;
use Hidehalo\Nanoid\Client;

readonly class ClientTokenGenerator implements ClientTokenGeneratorInterface
{
    public function generate(): ClientToken
    {
        $client = new Client();

        return ClientToken::create($client->formatedId(
            '0123456789abcdefghijklmABCDEFGHIJKLMN',
            12,
        ));
    }
}
