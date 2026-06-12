<?php

declare(strict_types=1);

namespace App\Menu\Application\ReadModel;

class MenuReadModel
{
    public function __construct(
        private readonly string $menuId,
        private readonly string $restaurantId,
        private readonly string $name,
        private readonly array $categories,
    ) {
    }

    public function toArray(): array
    {
        return [
            'menu_id' => $this->menuId,
            'restaurant_id' => $this->restaurantId,
            'name' => $this->name,
            'categories' => $this->categories,
        ];
    }
}
