<?php

declare(strict_types=1);

namespace App\Payment\Domain\ValueObject;

readonly class Provider
{
    private function __construct(
        private string $providerName,
    ) {
        // assert is url ?
    }

    public static function create(string $providerName): self
    {
        return new self($providerName);
    }

    public function getValue(): string
    {
        return $this->providerName;
    }
}
