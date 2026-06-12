<?php

declare(strict_types=1);

namespace App\Shared\Domain\ValueObject;

use Webmozart\Assert\Assert;

final class ConfigSetId
{
    private int $id;

    private function __construct(int $id)
    {
        Assert::positiveInteger($id, 'Config set id must be positive integer.');

        $this->id = $id;
    }

    public static function create(int $id): self
    {
        return new self($id);
    }

    public function getValue(): int
    {
        return $this->id;
    }
}
