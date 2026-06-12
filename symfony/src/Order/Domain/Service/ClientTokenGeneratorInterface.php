<?php

declare(strict_types=1);

namespace App\Order\Domain\Service;

use App\Shared\Domain\ValueObject\ClientToken;

interface ClientTokenGeneratorInterface
{
    public function generate(): ClientToken;
}
