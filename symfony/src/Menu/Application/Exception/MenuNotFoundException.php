<?php

declare(strict_types=1);

namespace App\Menu\Application\Exception;

use App\Shared\Domain\ValueObject\RestaurantId;
use RuntimeException;

class MenuNotFoundException extends RuntimeException
{
    public static function forRestaurantId(RestaurantId $restaurantId): self
    {
        return new self(sprintf('Menu not found for "%s" restaurant id.', $restaurantId->getValue()));
    }
}
