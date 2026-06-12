<?php

declare(strict_types=1);

namespace App\Shared\Infrastructure\Config\Mapper;

use App\Shared\Domain\Config\ConfigDataItem;

readonly class ConfigDataItemMapper
{
    public function toObject(array $data): ConfigDataItem
    {
        return new ConfigDataItem(
            (int) $data['id'],
            $data['path'],
            $data['value'],
        );
    }
}
