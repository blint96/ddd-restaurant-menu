<?php

declare(strict_types=1);

namespace App\Payment\Domain\Provider;

interface ProviderFactoryInterface
{
    public function provide(string $providerName): ProviderInterface;
}
