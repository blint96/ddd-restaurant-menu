<?php

declare(strict_types=1);

namespace App\Order\Domain\Repository;

use App\Order\Domain\ProductCollection;
use App\Shared\Domain\ValueObject\TableId;

interface ProductRepositoryInterface
{
    // TODO: maybe getProductsForOrderId() for not mixing aggregates (naming)
    public function getProductsForTableId(TableId $tableId): ProductCollection;
}
