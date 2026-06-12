<?php

declare(strict_types=1);

namespace App\Payment\Domain\ValueObject;

readonly class PaymentUrl
{
    private function __construct(
        private string $url,
    ) {
        // assert is url ?
    }

    public static function create(string $url): self
    {
        return new self($url);
    }

    public function getValue(): string
    {
        return $this->url;
    }
}
