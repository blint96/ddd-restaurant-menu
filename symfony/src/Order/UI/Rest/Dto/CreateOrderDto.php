<?php

declare(strict_types=1);

namespace App\Order\UI\Rest\Dto;

use App\Order\UI\Rest\Dto\CreateOrderDto\Item;
use Symfony\Component\Validator\Constraints as Assert;

readonly class CreateOrderDto
{
    /** @param Item[] $items */
    public function __construct(
        #[Assert\NotBlank]
        #[Assert\Valid]
        #[Assert\All(
            new Assert\Type(Item::class),
        )]
        public array $items,
    ) {
    }

    public function getItems(): array
    {
        return array_map(
            fn (Item $item) => $item->toArray(),
            $this->items,
        );
    }

    public function toArray(): array
    {
        return [
            'items' => $this->getItems(),
        ];
    }
}
