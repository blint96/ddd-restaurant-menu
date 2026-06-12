<?php

declare(strict_types=1);

namespace App\Shared\Domain\ValueObject;

use Webmozart\Assert\Assert;

readonly class ClientToken
{
    private string $token;

    private function __construct(string $token)
    {
        // TODO: Asserts

        $this->token = $token;
    }

    public static function create(string $token): self
    {
        return new self($token);
    }

    public function getValue(): string
    {
        return $this->token;
    }

    public function equals(self $otherToken): bool
    {
        return $otherToken->token === $this->token;
    }
}
