<?php

declare(strict_types=1);

namespace App\Menu\Infrastructure\ReadModel\Mapper;

use App\Menu\Application\ReadModel\CategoryReadModel;

class CategoryReadModelMapper
{
    public function toObject(array $data, array $products): CategoryReadModel
    {
        return new CategoryReadModel(
            $data['id'],
            $data['name'],
            $products,
        );
    }
}
