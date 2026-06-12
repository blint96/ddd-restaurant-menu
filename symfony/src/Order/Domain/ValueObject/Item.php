<?php

declare(strict_types=1);

namespace App\Order\Domain\ValueObject;

use App\Shared\Domain\ValueObject\ItemId;
use App\Shared\Domain\ValueObject\Money;
use App\Shared\Domain\ValueObject\ProductId;

readonly class Item
{
    private function __construct(
        private ItemId $itemId,
        private ProductId $productId,
        private Money $unitPrice,
        private Quantity $quantity,
    ) {
    }

    public static function create(ItemId $itemId, ProductId $productId, Money $unitPrice, Quantity $quantity): self
    {
        return new self($itemId, $productId, $unitPrice, $quantity);
    }

    public function getItemId(): ItemId
    {
        return $this->itemId;
    }

    public function getProductId(): ProductId
    {
        return $this->productId;
    }

    public function getUnitPrice(): Money
    {
        return $this->unitPrice;
    }

    public function getTotalPrice(): Money
    {
        return $this->getUnitPrice()->multiplyBy($this->quantity->getValue());
    }

    public function getQuantity(): Quantity
    {
        return $this->quantity;
    }
}
