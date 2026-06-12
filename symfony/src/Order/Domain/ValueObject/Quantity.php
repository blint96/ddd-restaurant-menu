<?php

declare(strict_types=1);

namespace App\Order\Domain\ValueObject;

use Webmozart\Assert\Assert;

readonly class Quantity
{
    private int $quantity;

    private function __construct(int $quantity)
    {
        Assert::notNull($quantity, 'Quantity cannot be null.');
        Assert::positiveInteger($quantity, 'Quantity must be an positive integer.');

        $this->quantity = $quantity;
    }

    public static function create(int $quantity): self
    {
        return new self($quantity);
    }

    public function getValue(): int
    {
        return $this->quantity;
    }
}
