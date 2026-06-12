<?php

declare(strict_types=1);

namespace App\Menu\Application\Exception;

use App\Shared\Domain\ValueObject\TableId;
use RuntimeException;

class TableNotFoundException extends RuntimeException
{
    public static function forId(TableId $tableId): self
    {
        return new self(sprintf('Table with ID %s was not found.', $tableId->getValue()));
    }
}
