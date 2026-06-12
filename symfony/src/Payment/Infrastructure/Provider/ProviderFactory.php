<?php

declare(strict_types=1);

namespace App\Payment\Infrastructure\Provider;

use App\Payment\Domain\Provider\ProviderFactoryInterface;
use App\Payment\Domain\Provider\ProviderInterface;
use App\Payment\Infrastructure\Provider\Dummy\DummyProvider;
use App\Payment\Infrastructure\Provider\Payu\PayuProvider;

class ProviderFactory implements ProviderFactoryInterface
{
    public function __construct(private readonly PayuProvider $payuProvider) {
    }

    // TODO: provide by arg $providerName or something
    public function provide(string $providerName): ProviderInterface
    {
        // TODO: ProviderNotFoundException

        return $this->payuProvider;
    }
}
