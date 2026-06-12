<?php

declare(strict_types=1);

namespace App\Shared\Application\ReadModel;

use App\Shared\Domain\ValueObject\TableId;

interface RestaurantReadModelRepositoryInterface
{
    public function findForTableId(TableId $tableId): RestaurantReadModel;
}
