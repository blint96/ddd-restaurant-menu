<?php

declare(strict_types=1);

namespace App\Payment\Domain\ValueObject;

use Webmozart\Assert\Assert;

readonly class Email
{
    private function __construct(private string $email) {
        Assert::notEmpty($email, 'Email should not be empty');
        Assert::email($email, 'Email must be a valid email address.');
    }

    public static function create(string $email): self
    {
        return new self($email);
    }

    public function getValue(): string
    {
        return $this->email;
    }
}
