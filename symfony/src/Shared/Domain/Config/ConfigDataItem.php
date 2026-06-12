<?php

declare(strict_types=1);

namespace App\Shared\Domain\Config;

readonly class ConfigDataItem
{
    public function __construct(
        private ?int $id = null,
        private string $key,
        private string $value,
    ) {
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getKey(): string
    {
        return $this->key;
    }

    public function getValue(): string
    {
        return $this->value;
    }
}
