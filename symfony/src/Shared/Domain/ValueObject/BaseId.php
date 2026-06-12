<?php

declare(strict_types=1);

namespace App\Shared\Domain\ValueObject;

use Webmozart\Assert\Assert;

abstract class BaseId
{
    public const string FIELD_NAME = 'BaseId';

    protected string $id;

    protected function __construct(string $id)
    {
        Assert::digits($id, sprintf('%s must contain only digits. Got: %s', static::FIELD_NAME, $id));

        $this->id = $id;
    }

    public static function create(string $id): static
    {
        return new static($id);
    }

    public function equals(self $id): bool
    {
        return $id->id === $this->id;
    }

    public function getValue(): string
    {
        return $this->id;
    }
}
