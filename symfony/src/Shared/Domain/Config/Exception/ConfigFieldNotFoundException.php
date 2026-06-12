<?php

declare(strict_types=1);

namespace App\Shared\Domain\Config\Exception;

use DomainException;

class ConfigFieldNotFoundException extends DomainException
{
    public static function createForKey(string $key): self
    {
        return new self(sprintf('Config field %s not found', $key));
    }
}
