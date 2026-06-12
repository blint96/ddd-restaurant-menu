<?php

declare(strict_types=1);

namespace App\Shared\Domain\Config;

use IteratorAggregate;
use Traversable;
use ArrayIterator;

readonly class ConfigDataCollection implements IteratorAggregate
{
    /** @var ConfigDataItem[] */
    private array $items;

    public function __construct(ConfigDataItem ...$items)
    {
        $this->items = $items;
    }

    public function getByKey(string $key): ?ConfigDataItem
    {
        foreach ($this->items as $item) {
            if ($item->getKey() === $key) {
                return $item;
            }
        }

        return null;
    }

    public function getIterator(): Traversable
    {
        return new ArrayIterator($this->items);
    }
}
