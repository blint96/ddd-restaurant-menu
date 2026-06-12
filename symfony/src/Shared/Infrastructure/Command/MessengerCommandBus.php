<?php

declare(strict_types=1);

namespace App\Shared\Infrastructure\Command;

use App\Shared\Domain\Command\Command;
use App\Shared\Domain\Command\CommandBusInterface;
use Symfony\Component\DependencyInjection\Attribute\Target;
use Symfony\Component\Messenger\HandleTrait;
use Symfony\Component\Messenger\MessageBusInterface;

class MessengerCommandBus implements CommandBusInterface
{
    use HandleTrait;

    private MessageBusInterface $messageBus; // for HandleTrait purposes

    public function __construct(
        private readonly MessageBusInterface $commandBus
    ) {
        $this->messageBus = $this->commandBus;
    }

    public function dispatch(Command $command): void
    {
        $this->commandBus->dispatch($command);
    }

    public function execute(Command $command): mixed
    {
        return $this->handle($command);
    }
}
