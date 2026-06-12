<?php

declare(strict_types=1);

namespace App\Order\Domain\ValueObject;

use InvalidArgumentException;

readonly class OrderStatus
{
    public const string NEW = 'NEW';
    public const string PAID = 'PAID';
    public const string IN_PROGRESS = 'IN_PROGRESS';
    public const string FINISHED = 'FINISHED';

    private const array ALLOWED_VALUES = [
        self::NEW,
        self::PAID,
        self::IN_PROGRESS,
        self::FINISHED,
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

    public static function new(): self
    {
        return new self(self::NEW);
    }

    public static function paid(): self
    {
        return new self(self::PAID);
    }

    public function toString(): string
    {
        return $this->value;
    }

    public function equals(OrderStatus $other): bool
    {
        return $this->value === $other->value;
    }

    public function isNew(): bool
    {
        return $this->value === self::NEW;
    }
}
