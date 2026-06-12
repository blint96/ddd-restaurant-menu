<?php

declare(strict_types=1);

namespace App\Payment\Domain\ValueObject;

use InvalidArgumentException;

readonly class Status
{
    public const string NEW = 'NEW';
    public const string IN_PROGRESS = 'IN_PROGRESS';
    public const string PAID = 'PAID';
    public const string CANCELED = 'CANCELED';

    private const array ALLOWED_VALUES = [
        self::NEW,
        self::IN_PROGRESS,
        self::PAID,
        self::CANCELED,
    ];

    private function __construct(private string $value) {
        if (!in_array($this->value, self::ALLOWED_VALUES, true)) {
            throw new InvalidArgumentException(sprintf('Invalid order status: %s', $this->value));
        }
    }

    public static function fromString(string $value): self
    {
        return new self($value);
    }

    public static function canceled(): self
    {
        return new self(self::CANCELED);
    }

    public static function new(): self
    {
        return new self(self::NEW);
    }

    public static function paid(): self
    {
        return new self(self::PAID);
    }

    public static function inProgress(): self
    {
        return new self(self::IN_PROGRESS);
    }

    public function toString(): string
    {
        return $this->value;
    }

    public function equals(Status $other): bool
    {
        return $this->value === $other->value;
    }

    public function isNew(): bool
    {
        return self::NEW === $this->value;
    }

    public function isCanceled(): bool
    {
        return self::CANCELED === $this->value;
    }

    public function isPaid(): bool
    {
        return self::PAID === $this->value;
    }
}
