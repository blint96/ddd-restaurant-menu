<?php

declare(strict_types=1);

namespace App\Menu\Infrastructure\ReadModel\Mapper;

use App\Menu\Application\ReadModel\MenuReadModel;

class MenuReadModelMapper
{
    public function toObject(array $data, array $categories): MenuReadModel
    {
        return new MenuReadModel(
            $data['id'],
            $data['restaurant_id'],
            $data['name'],
            $categories,
        );
    }
}
