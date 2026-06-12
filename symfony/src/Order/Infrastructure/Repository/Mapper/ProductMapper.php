<?php

namespace App\Order\Infrastructure\Repository\Mapper;

use App\Order\Domain\ValueObject\Product;
use App\Shared\Domain\ValueObject\Money;
use App\Shared\Domain\ValueObject\ProductId;

readonly class ProductMapper
{
    public function toObject(array $data): Product
    {
        return Product::create(
            ProductId::create($data['id']),
            Money::createFromCents($data['price']),
        );
    }
}
