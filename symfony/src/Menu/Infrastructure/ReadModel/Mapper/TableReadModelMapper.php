<?php

declare(strict_types=1);

namespace App\Menu\Infrastructure\ReadModel\Mapper;

use App\Menu\Application\ReadModel\TableReadModel;

class TableReadModelMapper
{
    public function toObject(array $data): TableReadModel
    {
        return new TableReadModel(
            $data['id'],
            $data['restaurant_id'],
            $data['description'],
        );
    }
}
