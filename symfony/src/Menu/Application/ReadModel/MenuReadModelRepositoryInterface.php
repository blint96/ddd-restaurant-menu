<?php

declare(strict_types=1);

namespace App\Menu\Application\ReadModel;

use App\Shared\Domain\ValueObject\RestaurantId;

interface MenuReadModelRepositoryInterface
{
    public function getMenuForRestaurant(RestaurantId $restaurantId): MenuReadModel;
}
