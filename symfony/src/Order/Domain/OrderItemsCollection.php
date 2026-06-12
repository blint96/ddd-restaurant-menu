<?php

declare(strict_types=1);

namespace App\Order\Domain;

use App\Order\Domain\ValueObject\Item;
use App\Shared\Domain\ValueObject\Money;
use Webmozart\Assert\Assert;

readonly class OrderItemsCollection
{
    /** @var Item[] */
    private array $items;

    private function __construct(array $items)
    {
        Assert::allIsInstanceOf($items, Item::class);
        Assert::notEmpty($items, 'Order must contain at least one item.');

        $this->items = $items;
    }

    public static function fromArray(array $items): self
    {
        return new self($items);
    }

    public function getTotalPrice(): Money
    {
        return array_reduce(
            $this->items,
            fn(Money $sum, Item $item) => $sum->add($item->getTotalPrice()),
            Money::createFromCents(0)
        );
    }

    /** @return Item[] */
    public function toArray(): array
    {
        return $this->items;
    }

    public function count(): int
    {
        return count($this->items);
    }
}
