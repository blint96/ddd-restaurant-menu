<?php

declare(strict_types=1);

namespace App\Shared\Domain\Event;

interface EventBusInterface
{
    public function dispatch(Event $event): void;

    /** @param Event[] $events */
    public function publishEvents(array $events): void;
}
