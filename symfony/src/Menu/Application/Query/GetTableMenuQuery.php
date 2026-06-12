<?php

declare(strict_types=1);

namespace App\Menu\Application\Query;

use App\Shared\Domain\Query\Query;
use App\Shared\Domain\ValueObject\TableId;

final class GetTableMenuQuery extends Query
{
    public function __construct(private readonly TableId $tableId) {
    }

    public function getTableId(): TableId
    {
        return $this->tableId;
    }
}
