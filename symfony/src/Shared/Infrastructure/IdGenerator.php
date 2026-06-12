<?php

declare(strict_types=1);

namespace App\Shared\Infrastructure;

use App\Shared\Domain\IdGeneratorInterface;
use App\Shared\Infrastructure\Sonyflake\SequenceResolverProvider;
use Godruoyi\Snowflake\Sonyflake;

class IdGenerator implements IdGeneratorInterface
{
    public function __construct(private readonly SequenceResolverProvider $sequenceResolverProvider) {
    }

    public function generate(): string
    {
        return
            new Sonyflake()
            ->setSequenceResolver($this->sequenceResolverProvider->provide())
            ->id();
    }
}
