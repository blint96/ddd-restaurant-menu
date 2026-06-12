<?php

declare(strict_types=1);

namespace App\Menu\Application\ReadModel;

class TableReadModel
{
    public function __construct(
        private readonly string $tableId,
        private readonly string $restaurantId,
        private readonly string $description,
    ) {
    }

    public function getRestaurantId(): string
    {
        return $this->restaurantId;
    }
}
