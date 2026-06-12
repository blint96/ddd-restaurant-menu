<?php

declare(strict_types=1);

namespace App\Menu\Application\ReadModel;

use App\Shared\Domain\ValueObject\TableId;

interface TableReadModelRepositoryInterface
{
    public function getTableForId(TableId $tableId): TableReadModel;
}
