<?php

declare(strict_types=1);

namespace App\Shared\Application;

use App\Shared\Domain\Config\ConfigRepositoryInterface;
use App\Shared\Domain\Config\ConfigSet;
use App\Shared\Domain\ValueObject\ConfigSetId;
use App\Shared\Domain\ValueObject\RestaurantId;

readonly class ConfigResolver
{
    public function __construct(private ConfigRepositoryInterface $configRepository) {
    }

    public function resolveCurrentConfigSetId(RestaurantId $restaurantId): ConfigSetId
    {
        return $this->configRepository->resolveCurrentConfigSetId($restaurantId);
    }

    public function resolveById(ConfigSetId $configSetId): ConfigSet
    {
        return $this->configRepository->resolveById($configSetId);
    }
}
