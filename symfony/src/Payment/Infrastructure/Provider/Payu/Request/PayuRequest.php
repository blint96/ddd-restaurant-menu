<?php

declare(strict_types=1);

namespace App\Payment\Infrastructure\Provider\Payu\Request;

abstract class PayuRequest
{
    public abstract function toArray(): array;

    public abstract function getUrl(): string;
}
