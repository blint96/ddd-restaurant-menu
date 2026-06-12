<?php

declare(strict_types=1);

namespace App\Shared\Domain\Config;

use App\Shared\Domain\Config\Exception\ConfigFieldNotFoundException;
use App\Shared\Domain\ValueObject\ConfigSetId;

readonly class ConfigSet
{
    protected function __construct(
        private ?ConfigSetId $configSetId = null,
        private ConfigDataCollection $configDataCollection,
    ) {
    }

    public static function load(ConfigSetId $configSetId, ConfigDataCollection $configDataCollection): self
    {
        return new self($configSetId, $configDataCollection);
    }

    public function get(string $key): string
    {
        $configDataItem = $this->configDataCollection->getByKey($key);

        if (null === $configDataItem) {
            throw ConfigFieldNotFoundException::createForKey($key);
        }

        return $configDataItem->getValue();
    }

    public function getConfigSetId(): ?ConfigSetId
    {
        return $this->configSetId;
    }
}
