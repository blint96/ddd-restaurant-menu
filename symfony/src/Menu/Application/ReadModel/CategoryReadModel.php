<?php

declare(strict_types=1);

namespace App\Menu\Application\ReadModel;

class CategoryReadModel
{
    public function __construct(
        private readonly string $id,
        private readonly string $name,
        private readonly array $products,
    ) {
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'products' => $this->products,
        ];
    }
}
