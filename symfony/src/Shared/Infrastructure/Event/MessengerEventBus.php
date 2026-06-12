<?php

declare(strict_types=1);

namespace App\Shared\Infrastructure\Event;

use App\Shared\Domain\Event\Event;
use App\Shared\Domain\Event\EventBusInterface;
use Symfony\Component\DependencyInjection\Attribute\Target;
use Symfony\Component\Messenger\MessageBusInterface;
use Webmozart\Assert\Assert;

readonly class MessengerEventBus implements EventBusInterface
{
    public function __construct(
        #[Target('event.bus')]
        private MessageBusInterface $eventBus
    ) {
    }

    public function dispatch(Event $event): void
    {
        $this->eventBus->dispatch($event);
    }

    public function publishEvents(array $events): void
    {
        Assert::allIsInstanceOf($events, Event::class);

        foreach ($events as $event) {
            $this->dispatch($event);
        }
    }
}
