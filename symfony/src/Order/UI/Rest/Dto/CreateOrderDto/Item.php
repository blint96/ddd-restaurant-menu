<?php

declare(strict_types=1);

namespace App\Order\UI\Rest\Dto\CreateOrderDto;

use Symfony\Component\Validator\Constraints as Assert;

readonly class Item
{
    public function __construct(
        #[Assert\NotBlank]
        public string $id,

        #[Assert\NotBlank]
        #[Assert\Positive]
        public int $quantity,
    ) {
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'quantity' => $this->quantity,
        ];
    }
}
