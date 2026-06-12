<?php

declare(strict_types=1);

namespace App\Shared\Infrastructure\Config\Mapper;

use App\Shared\Domain\Config\ConfigDataCollection;
use App\Shared\Domain\Config\ConfigSet;
use App\Shared\Domain\ValueObject\ConfigSetId;

readonly class ConfigSetMapper
{
    public function toObject(array $data, ConfigDataCollection $configDataCollection): ConfigSet
    {
        return ConfigSet::load(
            ConfigSetId::create((int) $data['id']),
            $configDataCollection,
        );
    }
}
