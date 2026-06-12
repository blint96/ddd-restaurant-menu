<?php

declare(strict_types=1);

namespace App\Shared\Domain\Config;

use App\Shared\Domain\ValueObject\ConfigSetId;
use App\Shared\Domain\ValueObject\RestaurantId;

interface ConfigRepositoryInterface
{
    public function resolveCurrentConfigSetId(RestaurantId $restaurantId): ConfigSetId;

    public function resolveById(ConfigSetId $configSetId): ConfigSet;
}
