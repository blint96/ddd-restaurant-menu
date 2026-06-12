<?php

declare(strict_types=1);

namespace App\Menu\Infrastructure\ReadModel\Mapper;

use App\Menu\Application\ReadModel\ProductReadModel;
use App\Shared\Domain\ValueObject\Money;

class ProductReadModelMapper
{
    public function toObject(array $data): ProductReadModel
    {
        return new ProductReadModel(
            $data['id'],
            $data['name'],
            $data['description'],
            Money::createFromCents((int) $data['price'])->getAsDecimalString(),
        );
    }
}
