<?php

declare(strict_types=1);

namespace App\Shared\Domain\ValueObject;

use Webmozart\Assert\Assert;

final class Money
{
    private int $cents;

    private function __construct(int $cents)
    {
        Assert::greaterThanEq($cents, 0, 'Money value cannot be negative.');
        $this->cents = $cents;
    }

    public static function createFromDecimalString(string $value): self
    {
        Assert::regex($value, '/^\d+(\.\d{1,2})?$/', 'Invalid money format. Expected format like "12" or "12.34".');

        if (str_contains($value, '.')) {
            $centsString = \bcmul($value, '100', 0);
        } else {
            $centsString = \bcmul($value, '100', 0);
        }

        if (!is_numeric($centsString)) {
            throw new \InvalidArgumentException('Failed to convert string to cents.');
        }

        return new self((int) $centsString);
    }

    public function multiplyBy(int $multiplier): self
    {
        Assert::greaterThanEq($multiplier, 0, 'Multiplier cannot be negative.');

        return new self($this->cents * $multiplier);
    }

    public function add(self $other): self
    {
        return new self($this->cents + $other->cents);
    }

    public function isMoreThan(Money $amount): bool
    {
        return $this->cents > $amount->cents;
    }

    public function equals(Money $amount): bool
    {
        return $this->cents === $amount->cents;
    }

    public static function createFromCents(int $cents): self
    {
        return new self($cents);
    }

    public function getCents(): int
    {
        return $this->cents;
    }

    public function getAsDecimalString(): string
    {
        return \bcdiv((string) $this->cents, '100', 2);
    }
}
