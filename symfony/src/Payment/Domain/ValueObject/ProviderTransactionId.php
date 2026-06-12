<?php

declare(strict_types=1);

namespace App\Payment\Domain\ValueObject;

readonly class ProviderTransactionId
{
    private function __construct(
        private string $providerTransactionId,
    ) {
    }

    public static function create(string $providerTransactionId): self
    {
        return new self($providerTransactionId);
    }

    public function getValue(): string
    {
        return $this->providerTransactionId;
    }
}
