<?php

declare(strict_types=1);

namespace App\Order\Domain\ValueObject;

use App\Shared\Domain\ValueObject\Money;
use App\Shared\Domain\ValueObject\ProductId;

readonly class Product
{
    private function __construct(
        private ProductId $productId,
        private Money $unitPrice,
    ) {
    }

    public static function create(ProductId $productId, Money $unitPrice): self
    {
        return new self($productId, $unitPrice);
    }

    public function getProductId(): ProductId
    {
        return $this->productId;
    }

    public function getUnitPrice(): Money
    {
        return $this->unitPrice;
    }
}
