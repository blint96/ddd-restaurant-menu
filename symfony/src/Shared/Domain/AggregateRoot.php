<?php

declare(strict_types=1);

namespace App\Shared\Domain;

use App\Shared\Domain\Event\Event;

abstract class AggregateRoot
{
    protected string $id;

    /** @var array<Event> */
    private array $events = [];

    protected function __construct(string $id)
    {
        $this->id = $id;
    }

    public function getId(): string
    {
        return $this->id;
    }

    final public function pullEvents(): array
    {
        $events = $this->events;
        $this->events = [];

        return $events;
    }

    final protected function record(Event $event): void
    {
        $this->events[] = $event;
    }
}
