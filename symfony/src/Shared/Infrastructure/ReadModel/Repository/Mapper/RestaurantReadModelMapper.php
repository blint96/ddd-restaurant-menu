<?php

declare(strict_types=1);

namespace App\Shared\Infrastructure\ReadModel\Repository\Mapper;

use App\Shared\Application\ReadModel\RestaurantReadModel;
use App\Shared\Domain\ValueObject\RestaurantId;

readonly class RestaurantReadModelMapper
{
    public function toObject(array $data): RestaurantReadModel
    {
        return new RestaurantReadModel(
            RestaurantId::create($data['id']),
            $data['name'],
        );
    }
}
