<?php

declare(strict_types=1);

namespace App\Shared\Application\ReadModel;

use App\Shared\Domain\ValueObject\RestaurantId;

readonly class RestaurantReadModel
{
    public function __construct(
        private RestaurantId $id,
        private string $name,
    ) {
    }

    public function getId(): RestaurantId
    {
        return $this->id;
    }

    public function getName(): string
    {
        return $this->name;
    }
}
